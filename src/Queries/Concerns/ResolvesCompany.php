<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Queries\Concerns;

use Diepxuan\Catalog\Exceptions\CompanyAccessDeniedException;
use Diepxuan\Catalog\Services\CatalogService;
use Diepxuan\Catalog\Support\RequestContext;
use InvalidArgumentException;

/**
 * Xác định mã công ty cho một Query, dùng chung web + API.
 *
 * Ngữ cảnh khác nhau nên nguồn cũng khác, nhưng kết quả phải luôn là chuỗi
 * đúng độ dài cột `NVARCHAR(3)`:
 *
 * | Ngữ cảnh | Nguồn |
 * |---|---|
 * | Web (Livewire) | `CatalogService::company()` — đọc session `selected_company` |
 * | API (token) | Không có session -> client PHẢI truyền `ma_cty`, đã kiểm quyền |
 *
 * KHÔNG fallback hằng số: mã công ty sai sẽ đọc/ghi nhầm dữ liệu kế toán.
 */
trait ResolvesCompany
{
    /**
     * Chuẩn hoá và kiểm tra mã công ty.
     *
     * @param null|string $maCty Mã client truyền (API) hoặc null (web)
     *
     * @throws InvalidArgumentException Khi không xác định được công ty
     */
    protected function resolveCompanyCode(?string $maCty = null): string
    {
        $code = null === $maCty ? '' : trim($maCty);

        if ('' === $code) {
            // RequestContext ưu tiên header `X-Company-Id` (API) rồi session (web).
            $code = app()->bound(RequestContext::class)
                ? app(RequestContext::class)->company()
                : (string) (app(CatalogService::class)->company()?->ma_cty ?? '');
        }

        // Bảo toàn leading zero theo cột NVARCHAR(3): '1' -> '001'.
        if (ctype_digit($code) && \strlen($code) < 3) {
            $code = str_pad($code, 3, '0', STR_PAD_LEFT);
        }

        if ('' === $code) {
            throw new InvalidArgumentException(
                'Không xác định được mã công ty. Truyền query `ma_cty` hoặc đăng nhập bằng user có liên kết SimbaERP.'
            );
        }

        return $code;
    }

    /**
     * Kiểm tra user có quyền trên công ty này không.
     *
     * Bắt buộc với API: không cho client đọc dữ liệu công ty khác bằng cách
     * truyền `ma_cty` tuỳ ý.
     */
    protected function assertCompanyAccess(string $maCty): void
    {
        $allowed = app(CatalogService::class)
            ->companies()
            ->pluck('ma_cty')
            ->map(static fn ($code): string => (string) $code)
            ->all()
        ;

        // Không có liên kết Simba (dev/SSO) -> bỏ qua kiểm tra, giữ hành vi cũ.
        if ([] === $allowed) {
            return;
        }

        if (!\in_array($maCty, $allowed, true)) {
            // 403 (không phải 500): lỗi phân quyền phía client.
            throw CompanyAccessDeniedException::forCompany($maCty);
        }
    }
}
