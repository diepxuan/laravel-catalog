<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMNHHD;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **NHÓM HỢP ĐỒNG** `SiDmNhHd` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `So\Dict\Sidmnhhd` (+ alias Po/In) và API
 * `Api\V1\So\Dict\SidmnhhdController` (+ alias Po/In) đều gọi class này.
 *
 * ## 1 bảng — 3 menu — 3 route
 *
 * `So` (06.90.31), `Po` (10.90.07), `IN` (14.90.25) dùng chung bảng `SiDmNhHd`.
 *
 * ## 4 dòng (cty 002)
 *
 * `B001`, `B002`, `M001`, `M002` (task 084 verify).
 *
 * ## SP `asSIGetDMNHHD` (3 tham số)
 *
 * | Param | Ý nghĩa |
 * |---|---|
 * | `pMa_cty` | mã công ty |
 * | `pMa_nhhd` | mã nhóm (prefix search) |
 * | `pStruct` | `'0'` |
 *
 * Nguồn dữ liệu: `asSIGetDMNHHD`.
 */
final class SidmnhhdQuery
{
    use ResolvesCompany;

    /**
     * Danh sách nhóm hợp đồng.
     *
     * @param null|string $search prefix theo `ma_nhhd` (SP làm prefix)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMNHHD::call([
            'pMa_cty'  => $companyCode,
            // Web truyen `$this->pMa_nhhd` (mac dinh '') -> chuoi rong khi khong search.
            'pMa_nhhd' => trim((string) ($search ?? '')),
            'pStruct'  => '0',
        ]);
    }

    /**
     * Một nhóm hợp đồng theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maNhhd, ?string $maCty = null): ?object
    {
        $target = trim($maNhhd);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maNhhd, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_nhhd')) === $target) {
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
