<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-07
 */

namespace Diepxuan\Catalog\Exceptions;

use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

/**
 * Lỗi trong quá trình xác thực 2FA của API.
 *
 * Trả HTTP status phù hợp thay vì 500:
 * - `expired()`          → **422** challenge không tồn tại/hết hạn
 * - `tooManyAttempts()`  → **429** nhập sai quá số lần cho phép
 * - `invalidCode()`      → **422** mã sai (còn lượt thử)
 */
final class TwoFactorChallengeException extends RuntimeException implements HttpExceptionInterface
{
    public static function expired(): self
    {
        return new self('Phiên xác thực đã hết hạn. Vui lòng đăng nhập lại.', 422);
    }

    public static function tooManyAttempts(): self
    {
        return new self('Quá nhiều lần thử. Vui lòng đăng nhập lại.', 429);
    }

    public static function invalidCode(int $remaining): self
    {
        return new self("Mã xác thực không đúng. Còn {$remaining} lần thử.", 422);
    }

    public function getStatusCode(): int
    {
        return $this->getCode() > 0 ? $this->getCode() : 422;
    }

    /**
     * @return array<string, string>
     */
    public function getHeaders(): array
    {
        return [];
    }
}
