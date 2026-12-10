<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Http\Api\V1;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Diepxuan\Catalog\Support\TwoFactorChallenge;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Xác thực API cho app mobile (Expo / React Native).
 *
 * Cơ chế: Sanctum personal access token (Bearer), KHÔNG dùng session cookie.
 * - Web dùng session (Jetstream + Fortify) — không ảnh hưởng.
 * - App dùng token — độc lập hoàn toàn.
 *
 * Thiết kế: 1 thiết bị = 1 token (device_name). Đăng nhập lại cùng
 * device_name sẽ thu hồi token cũ, tránh tích tụ token rác.
 *
 * ## 2FA (task 442)
 *
 * API KHÔNG được yếu hơn web. Nếu user đã bật 2FA (đã confirm), `token()`
 * KHÔNG cấp token ngay mà trả `two_factor_required` + `challenge_token`.
 * Client đổi challenge + mã 6 số (hoặc recovery code) qua
 * `POST /auth/two-factor` để nhận access token thật.
 *
 * User **chưa** bật 2FA: cấp token luôn — giữ tương thích app hiện tại.
 *
 * Tài liệu: `docs/api/AUTH.md`.
 */
final class AuthController
{
    /** Thời hạn token (ngày). */
    private const TOKEN_TTL_DAYS = 30;

    /**
     * Cấp access token mới.
     *
     * POST /api/v1/auth/token
     * Body: { email, password, device_name }
     */
    public function token(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email'       => ['required', 'email'],
            'password'    => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:100'],
        ], [
            'email.required'       => 'Vui lòng nhập email.',
            'email.email'          => 'Email không đúng định dạng.',
            'password.required'    => 'Vui lòng nhập mật khẩu.',
            'device_name.required' => 'Thiếu tên thiết bị (device_name).',
        ]);

        $user = User::query()->where('email', $data['email'])->first();

        if (null === $user || !Hash::check($data['password'], (string) $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email hoặc mật khẩu không đúng.'],
            ]);
        }

        $deviceName = trim((string) $data['device_name']);

        // --- 2FA: KHONG cap token ngay neu user da bat 2FA ---
        // Dung `two_factor_confirmed_at` (khong phai `two_factor_secret`) vi
        // Fortify cau hinh 'confirm' => true: chi tinh la bat khi da confirm.
        if (self::requiresTwoFactor($user)) {
            $challenge = TwoFactorChallenge::start((int) $user->getKey(), $deviceName);

            return response()->json([
                'two_factor_required' => true,
                'challenge_token'     => $challenge['token'],
                'expires_at'          => $challenge['expires_at'],
                'ttl'                 => $challenge['ttl'],
                'methods'             => ['totp', 'recovery_code'],
                'message'             => 'Tài khoản đã bật xác thực hai yếu tố. '
                    . 'Gửi mã 6 số hoặc recovery code tới POST /api/v1/auth/two-factor.',
            ]);
        }

        return response()->json(self::issueToken($user, $deviceName));
    }

    /**
     * User có bắt buộc 2FA khi đăng nhập API không.
     *
     * Chỉ tính khi đã **confirm** — khớp `confirm => true` của Fortify.
     * `two_factor_secret` có nhưng chưa confirm thì Fortify coi là chưa bật.
     */
    public static function requiresTwoFactor(User $user): bool
    {
        return null !== $user->two_factor_confirmed_at;
    }

    /**
     * Cấp access token cho user đã xác thực xong.
     *
     * Dùng chung cho `token()` (user không bật 2FA) và `TwoFactorController`
     * (user đã xác thực 2FA) — tránh lặp logic cấp token ở 2 nơi.
     *
     * @return array{token:string, abilities:list<string>, expires_at:string, user:array<string,mixed>}
     */
    public static function issueToken(User $user, string $deviceName): array
    {
        // 1 thiết bị = 1 token: thu hồi token cũ cùng device_name.
        $user->tokens()->where('name', $deviceName)->delete();

        $expiresAt = now()->addDays(self::TOKEN_TTL_DAYS);
        $token     = $user->createToken($deviceName, ['*'], $expiresAt);

        return [
            'token'      => $token->plainTextToken,
            'abilities'  => ['*'],
            'expires_at' => $expiresAt->toIso8601String(),
            'user'       => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ];
    }

    /**
     * Thu hồi token hiện tại (đăng xuất).
     *
     * POST /api/v1/auth/revoke
     */
    public function revoke(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();

        if (null !== $token) {
            $token->delete();
        }

        return response()->json(['message' => 'Đã đăng xuất.']);
    }
}
