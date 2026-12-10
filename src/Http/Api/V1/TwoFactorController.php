<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-07
 */

namespace Diepxuan\Catalog\Http\Api\V1;

use App\Models\User;
use Diepxuan\Catalog\Exceptions\TwoFactorChallengeException;
use Diepxuan\Catalog\Support\TwoFactorChallenge;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;

/**
 * Bước 2 của đăng nhập API khi user đã bật 2FA.
 *
 * Luồng: `POST /auth/token` trả `challenge_token` → client gửi challenge +
 * mã 6 số (TOTP) **hoặc** recovery code tới đây để nhận access token thật.
 *
 * Một endpoint cho cả hai phương thức, phân biệt bằng field có mặt:
 * - `code`          : mã 6 số từ app authenticator
 * - `recovery_code` : mã dự phòng (`xxxxxxxxxx-xxxxxxxxxx`)
 *
 * Chống brute force: rate limit ở route (5/phút) + đếm số lần sai trong
 * challenge (5 lần → huỷ). Xem `TwoFactorChallenge`.
 */
final class TwoFactorController
{
    /**
     * POST /api/v1/auth/two-factor
     *
     * Body: { challenge_token, code } hoặc { challenge_token, recovery_code }
     */
    public function verify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'challenge_token' => ['required', 'string', 'max:128'],
            'code'            => ['required_without:recovery_code', 'nullable', 'string', 'max:10'],
            'recovery_code'   => ['required_without:code', 'nullable', 'string', 'max:64'],
        ], [
            'challenge_token.required' => 'Thiếu challenge_token. Gọi /auth/token trước.',
            'code.required_without'    => 'Cần gửi `code` (mã 6 số) hoặc `recovery_code`.',
            'recovery_code.required_without' => 'Cần gửi `code` (mã 6 số) hoặc `recovery_code`.',
        ]);

        $challengeToken = (string) $data['challenge_token'];

        // Đọc challenge — ném 422 nếu không tồn tại/hết hạn.
        $challenge = TwoFactorChallenge::find($challengeToken);

        $user = User::query()->find($challenge['user_id']);

        if (null === $user) {
            TwoFactorChallenge::forget($challengeToken);

            throw TwoFactorChallengeException::expired();
        }

        // User đã tắt 2FA sau khi xin challenge -> không cần xác thực nữa.
        if (!AuthController::requiresTwoFactor($user)) {
            TwoFactorChallenge::forget($challengeToken);

            return $this->issueResponse($user, (string) $challenge['device']);
        }

        $valid = null !== ($data['recovery_code'] ?? null)
            ? $this->verifyRecoveryCode($user, (string) $data['recovery_code'])
            : $this->verifyTotp($user, (string) $data['code']);

        if (!$valid) {
            // Ghi nhận lần sai — có thể ném 429 nếu hết lượt.
            $remaining = TwoFactorChallenge::registerFailure($challengeToken);

            // Không log mã/challenge — chỉ log ngữ cảnh.
            Log::warning('API 2FA verification failed', [
                'user_id'    => $user->getKey(),
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method'     => null !== ($data['recovery_code'] ?? null) ? 'recovery_code' : 'totp',
                'remaining'  => $remaining,
            ]);

            throw TwoFactorChallengeException::invalidCode($remaining);
        }

        // Dùng 1 lần — xoá ngay sau khi thành công.
        TwoFactorChallenge::forget($challengeToken);

        return $this->issueResponse($user, (string) $challenge['device']);
    }

    /**
     * Verify mã 6 số bằng provider của Fortify (không tự viết TOTP).
     *
     * `two_factor_secret` lưu **đã mã hoá** — provider tự decrypt.
     */
    private function verifyTotp(User $user, string $code): bool
    {
        if (null === $user->two_factor_secret) {
            return false;
        }

        // Chuẩn hoá: bỏ khoảng trắng app có thể chèn khi user copy.
        $code = preg_replace('/\s+/', '', $code) ?? '';

        if ('' === $code) {
            return false;
        }

        /** @var TwoFactorAuthenticationProvider $provider */
        $provider = app(TwoFactorAuthenticationProvider::class);

        return (bool) $provider->verify(
            decrypt($user->two_factor_secret),
            $code
        );
    }

    /**
     * Verify recovery code. Mỗi mã dùng **một lần** — đúng thì xoá khỏi danh sách.
     */
    private function verifyRecoveryCode(User $user, string $code): bool
    {
        $code = trim($code);

        if ('' === $code) {
            return false;
        }

        try {
            $codes = $user->recoveryCodes();
        } catch (\Throwable) {
            // `two_factor_recovery_codes` null hoặc không giải mã được.
            return false;
        }

        if (!\is_array($codes) || !\in_array($code, $codes, true)) {
            return false;
        }

        $user->replaceRecoveryCode($code);
        $user->save();

        return true;
    }

    /**
     * Cấp token và trả response thành công.
     */
    private function issueResponse(User $user, string $deviceName): JsonResponse
    {
        $payload = AuthController::issueToken($user, $deviceName);

        return response()->json($payload + [
            'two_factor_confirmed' => true,
        ]);
    }
}
