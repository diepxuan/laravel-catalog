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

        // 1 thiết bị = 1 token: thu hồi token cũ cùng device_name.
        $user->tokens()->where('name', $deviceName)->delete();

        $expiresAt = now()->addDays(self::TOKEN_TTL_DAYS);
        $token     = $user->createToken($deviceName, ['*'], $expiresAt);

        return response()->json([
            'token'      => $token->plainTextToken,
            'abilities'  => ['*'],
            'expires_at' => $expiresAt->toIso8601String(),
            'user'       => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ]);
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
