<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-07
 */

namespace Diepxuan\Catalog\Support;

use Diepxuan\Catalog\Exceptions\TwoFactorChallengeException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Phiên chờ xác thực 2FA của API.
 *
 * Luồng: `POST /auth/token` thấy user đã bật 2FA thì KHÔNG cấp token ngay mà
 * sinh `challenge_token` (lưu trong Cache, TTL 5 phút). Client gửi mã 6 số
 * hoặc recovery code tới `POST /auth/two-factor` kèm token đó để đổi lấy
 * access token thật.
 *
 * Vì sao dùng Cache thay vì session: API stateless, không có cookie. Cache
 * tự hết hạn, không cần bảng riêng.
 *
 * Lưu ý hạ tầng: hiện `CACHE_DRIVER=file` — chạy tốt trên 1 server. Nếu scale
 * nhiều server phải đổi sang `redis`/`memcached` để challenge dùng chung.
 */
final class TwoFactorChallenge
{
    /** TTL của challenge (phút). */
    public const TTL_MINUTES = 5;

    /** Số lần nhập sai tối đa trước khi huỷ challenge. */
    public const MAX_ATTEMPTS = 5;

    private const CACHE_PREFIX = 'api:2fa:challenge:';

    /**
     * Tạo challenge mới cho user + thiết bị.
     *
     * Challenge cũ của cùng user/thiết bị **không** bị xoá — mỗi lần đăng nhập
     * là một phiên độc lập, cả hai đều còn hạn 5 phút.
     *
     * @return array{token:string, expires_at:string, ttl:int}
     */
    public static function start(int $userId, string $deviceName): array
    {
        $token     = Str::random(64);
        $expiresAt = now()->addMinutes(self::TTL_MINUTES);

        Cache::put(self::key($token), [
            'user_id'  => $userId,
            'device'   => $deviceName,
            'attempts' => 0,
            'started'  => now()->toIso8601String(),
        ], $expiresAt);

        return [
            'token'      => $token,
            'expires_at' => $expiresAt->toIso8601String(),
            'ttl'        => self::TTL_MINUTES * 60,
        ];
    }

    /**
     * Đọc dữ liệu challenge còn hạn.
     *
     * @throws TwoFactorChallengeException Khi token không tồn tại/hết hạn
     *
     * @return array{user_id:int, device:string, attempts:int, started:string}
     */
    public static function find(string $token): array
    {
        $data = Cache::get(self::key($token));

        if (!\is_array($data) || !isset($data['user_id'])) {
            throw TwoFactorChallengeException::expired();
        }

        return $data;
    }

    /**
     * Ghi nhận một lần nhập sai.
     *
     * Trả về số lần còn lại. Hết lượt → xoá challenge và ném exception.
     *
     * @throws TwoFactorChallengeException Khi hết lượt thử
     */
    public static function registerFailure(string $token): int
    {
        $data = self::find($token);

        $attempts = (int) ($data['attempts'] ?? 0) + 1;
        $remaining = self::MAX_ATTEMPTS - $attempts;

        if ($remaining <= 0) {
            self::forget($token);

            throw TwoFactorChallengeException::tooManyAttempts();
        }

        $data['attempts'] = $attempts;

        // Giữ nguyên TTL còn lại của challenge.
        Cache::put(self::key($token), $data, now()->addMinutes(self::TTL_MINUTES));

        return $remaining;
    }

    /**
     * Xoá challenge (dùng 1 lần — sau khi xác thực thành công hoặc hết lượt).
     */
    public static function forget(string $token): void
    {
        Cache::forget(self::key($token));
    }

    /**
     * Đếm số lần đã nhập sai.
     */
    public static function attempts(string $token): int
    {
        $data = Cache::get(self::key($token));

        return \is_array($data) ? (int) ($data['attempts'] ?? 0) : 0;
    }

    private static function key(string $token): string
    {
        return self::CACHE_PREFIX . $token;
    }
}
