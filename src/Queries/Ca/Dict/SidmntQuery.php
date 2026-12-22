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
use Diepxuan\Simba\StoredProcedures\AsSIGetDMNT;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục NGOẠI TỆ `SiDmNt` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Ca\Dict\Sidmnt` và API
 * `Api\V1\Ca\Dict\SidmntController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component chỉ hiển thị bảng (không có nút thêm/sửa/xoá). API đối xứng
 * 1-1 nên chỉ đọc.
 *
 * Dữ liệu thật: **7 dòng cty 001**, **5 dòng cty 002**.
 *
 * Nguồn dữ liệu: `asSIGetDMNT` (pMa_cty, pMa_nt, pStruct).
 */
final class SidmntQuery
{
    use ResolvesCompany;

    /**
     * Danh sách ngoại tệ.
     *
     * @param null|string $search Prefix theo `ma_nt`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMNT::call([
            'pMa_cty' => $companyCode,
            'pMa_nt'  => trim((string) ($search ?? '')),
            'pStruct' => '0',
        ]);
    }

    /**
     * Một ngoại tệ theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maNt, ?string $maCty = null): ?object
    {
        $target = trim($maNt);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maNt, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_nt')) === $target) {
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
