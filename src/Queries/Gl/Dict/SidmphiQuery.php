<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Gl\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMPHI;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục KHOẢN MỤC PHÍ `SiDmPhi` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Dict\Sidmphi` (+ 2 alias `Sidmphi179004`,
 * `Sidmphi901020`) và API `Api\V1\Gl\Dict\SidmphiController` (+ 2 alias) đều
 * gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component CHỈ hiển thị bảng — view `gl/dict/sidmphi.blade.php` không có
 * nút thêm/sửa/xoá (`grep -c 'Thêm|Sửa|Xoá'` → 0). API đối xứng 1-1 nên cũng
 * chỉ đọc.
 *
 * ## 2 menu dùng chung bảng
 *
 * | Menu | Route |
 * |---|---|
 * | `17.90.04` | `gl.dict.sidmphi179004` |
 * | `90.10.20` | `gl.dict.sidmphi901020` |
 *
 * Dữ liệu thật: **7 dòng cty 001**, **4 dòng cty 002**.
 *
 * Nguồn dữ liệu: `asSIGetDMPHI` (pMa_cty, pMa_phi, pStruct).
 */
final class SidmphiQuery
{
    use ResolvesCompany;

    /**
     * Danh sách khoản mục phí.
     *
     * @param null|string $search Prefix theo `ma_phi` (SP làm prefix)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMPHI::call([
            'pMa_cty'  => $companyCode,
            // Web truyen `$this->pMa_phi` (mac dinh '') -> chuoi rong khi khong search.
            'pMa_phi'  => trim((string) ($search ?? '')),
            'pStruct'  => '0',
        ]);
    }

    /**
     * Một khoản mục phí theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maPhi, ?string $maCty = null): ?object
    {
        $target = trim($maPhi);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maPhi, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_phi')) === $target) {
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
