<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptBKN04;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Inrptbkn04` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `In\Rpt\Inrptbkn04` (extends `AbstractReport`) và API
 * `Api\V1\In\Rpt\Inrptbkn04Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay1`→`pNgay1`, `ngay2`→`pNgay2`, `soct1`→`pSoct1`, `soct2`→`pSoct2`, `loai_pn`→`pLoai_pn`, `ma_hd`→`pMa_Hd`, `ma_kh`→`pMa_kh`, `ma_vt`→`pMa_vt`, `ma_kho`→`pMa_kho`, `ma_vitri`→`pMa_vitri`, `ma_bp`→`pMa_bp`, `ma_nx`→`pMa_nx`, `tk_vt`→`pTK_VT`, `tk_du`→`pTK_Du`, `ma_nhvt`→`pMa_NhVT`, `ma_lo`→`pMa_lo`, `ma_phi`→`pMa_phi`, `ma_spct`→`pMa_spct`, `ma_nt`→`pMa_NT`, `dvt`→`pDVT`, `grouptype`→`pGroupType`, `loai_gd`→`pLoai_gd`
 *
 * Nguồn dữ liệu: `AsINRptBKN04`.
 */
final class Inrptbkn04Query
{
    use ResolvesCompany;

    /**
     * Danh sách dòng báo cáo.
     *
     * @param array<string, mixed> $q     Bộ lọc từ request
     * @param null|string          $maCty
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsINRptBKN04::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1'),
            'pNgay2' => $this->val($q, 'ngay2'),
            'pSoct1' => $this->val($q, 'soct1'),
            'pSoct2' => $this->val($q, 'soct2'),
            'pLoai_pn' => $this->val($q, 'loai_pn'),
            'pMa_Hd' => $this->val($q, 'ma_hd'),
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_vitri' => $this->val($q, 'ma_vitri'),
            'pMa_bp' => $this->val($q, 'ma_bp'),
            'pMa_nx' => $this->val($q, 'ma_nx'),
            'pTK_VT' => $this->val($q, 'tk_vt'),
            'pTK_Du' => $this->val($q, 'tk_du'),
            'pMa_NhVT' => $this->val($q, 'ma_nhvt'),
            'pMa_lo' => $this->val($q, 'ma_lo'),
            'pMa_phi' => $this->val($q, 'ma_phi'),
            'pMa_spct' => $this->val($q, 'ma_spct'),
            'pMa_NT' => $this->val($q, 'ma_nt'),
            'pDVT' => $this->val($q, 'dvt'),
            'pGroupType' => $this->val($q, 'grouptype'),
            'pLoai_gd' => $this->val($q, 'loai_gd'),
        ]);
    }

    /**
     * Tên cột của dòng đầu — báo cáo trả cột động.
     *
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        if (null === $first) {
            return [];
        }

        return array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    /**
     * Gia tri loc: null neu khong truyen/rong (web gui null -> SP bo qua dieu kien).
     */
    private function val(array $q, string $key): ?string
    {
        if (!isset($q[$key])) {
            return null;
        }

        $value = trim((string) $q[$key]);

        return '' === $value ? null : $value;
    }
}
