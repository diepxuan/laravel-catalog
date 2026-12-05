<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Exceptions;

use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

/**
 * User không có quyền trên mã công ty được yêu cầu.
 *
 * Trả HTTP 403 thay vì 500: đây là lỗi phân quyền phía client, không phải sự
 * cố hệ thống. Implements HttpExceptionInterface để Laravel render đúng status
 * và không lộ stack trace khi APP_DEBUG=false.
 */
final class CompanyAccessDeniedException extends RuntimeException implements HttpExceptionInterface
{
    private const STATUS = 403;

    public static function forCompany(string $maCty): self
    {
        return new self("Không có quyền truy cập công ty '{$maCty}'.");
    }

    public function getStatusCode(): int
    {
        return self::STATUS;
    }

    /**
     * @return array<string, string>
     */
    public function getHeaders(): array
    {
        return [];
    }
}
