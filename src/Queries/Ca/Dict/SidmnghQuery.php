<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Ca\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMNGH;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục NGÂN HÀNG `SiDmNgh` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Ca\Dict\Sidmngh` và API
 * `Api\V1\Ca\Dict\SidmnghController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component chỉ hiển thị bảng (không có nút thêm/sửa/xoá). API đối xứng
 * 1-1 nên chỉ đọc.
 *
 * Dữ liệu thật: **47 dòng cty 001 & 002**.
 *
 * Nguồn dữ liệu: `asSIGetDMNGH` (pMa_cty, pMa_ngh, pStruct).
 */
final class SidmnghQuery
{
    use ResolvesCompany;

    /**
     * Danh sách ngân hàng.
     *
     * @param null|string $search Prefix theo `ma_ngh`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMNGH::call([
            'pMa_cty' => $companyCode,
            'pMa_ngh' => trim((string) ($search ?? '')),
            'pStruct' => '0',
        ]);
    }

    /**
     * Một ngân hàng theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maNgh, ?string $maCty = null): ?object
    {
        $target = trim($maNgh);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maNgh, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_ngh')) === $target) {
                return $row;
            }
        }

        return null;
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
