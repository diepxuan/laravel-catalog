<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Support;

use Diepxuan\Catalog\Exceptions\CompanyAccessDeniedException;
use Diepxuan\Catalog\Services\CatalogService;
use RuntimeException;

/**
 * Resolve mã công ty cho MỌI thành phần (Livewire, Model, Service, API).
 *
 * Thay thế hoàn toàn hằng số `SModel::CTY = '001'` — hằng số này từng khiến
 * code chạy như thể luôn có công ty `001`, che giấu trường hợp user thuộc
 * công ty khác hoặc chưa liên kết SimbaERP.
 *
 * `ma_cty` là `NVARCHAR(3)`, KHÔNG phải IDENTITY (simba-docs/tables/sysCompany.md),
 * nên phải giữ dạng chuỗi và bảo toàn leading zero: `'1'` -> `'001'`.
 *
 * Dùng static để gọi được từ mọi nơi (component, model constant không dùng
 * static của app container, blade...).
 */
final class CompanyCode
{
    /**
     * Mã công ty hiện tại theo session/user — KHÔNG fallback.
     *
     * @throws RuntimeException Khi không xác định được công ty (fail-fast)
     */
    public static function current(): string
    {
        // RequestContext là nguồn duy nhất: nó tự ưu tiên header `X-Company-Id`
        // (API), rồi session (web). Không đọc thẳng CatalogService ở đây để
        // tránh 2 nơi tự quyết định khác nhau.
        if (app()->bound(RequestContext::class)) {
            return app(RequestContext::class)->company();
        }

        $company = app(CatalogService::class)->company();

        if (null === $company) {
            throw new RuntimeException(
                'Không xác định được mã công ty: user chưa liên kết SimbaERP.'
            );
        }

        return self::normalize((string) $company->ma_cty);
    }

    /**
     * Mã công ty hiện tại, trả `null` thay vì ném lỗi.
     *
     * Dùng cho ngữ cảnh chỉ đọc metadata, nơi thiếu công ty không phải lỗi
     * chặn (vd render menu, đọc danh mục quốc gia).
     */
    public static function optional(): ?string
    {
        $company = app(CatalogService::class)->company();

        if (null === $company) {
            return null;
        }

        $code = self::normalize((string) $company->ma_cty);

        return '' === $code ? null : $code;
    }

    /**
     * Chuẩn hoá mã công ty: trim, bảo toàn leading zero theo NVARCHAR(3).
     *
     * KHÔNG pad nếu mã không phải toàn chữ số (mã chữ như 'CTY01' giữ nguyên).
     */
    public static function normalize(string $maCty): string
    {
        $code = trim($maCty);

        if (ctype_digit($code) && \strlen($code) < 3) {
            $code = str_pad($code, 3, '0', STR_PAD_LEFT);
        }

        return $code;
    }

    /**
     * Kiểm tra user có quyền trên công ty này không.
     *
     * @throws CompanyAccessDeniedException Khi công ty ngoài phạm vi user
     */
    public static function assertAccess(string $maCty): void
    {
        $allowed = app(CatalogService::class)
            ->companies()
            ->pluck('ma_cty')
            ->map(static fn ($code): string => (string) $code)
            ->all()
        ;

        // User chưa liên kết Simba -> không có phạm vi, giữ hành vi cũ.
        if ([] === $allowed) {
            return;
        }

        $target = self::normalize($maCty);

        $allowed = array_map(static fn (string $code): string => self::normalize($code), $allowed);

        if (!\in_array($target, $allowed, true)) {
            throw CompanyAccessDeniedException::forCompany($target);
        }
    }
}
