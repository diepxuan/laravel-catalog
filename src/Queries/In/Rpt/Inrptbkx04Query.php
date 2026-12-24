<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptBKX04;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Inrptbkx04` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `In\Rpt\Inrptbkx04` (extends `AbstractReport`) và API
 * `Api\V1\In\Rpt\Inrptbkx04Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay1`→`pNgay1`, `ngay2`→`pNgay2`, `grouptype`→`pGroupType`, `soct1`→`pSoct1`, `soct2`→`pSoct2`, `ma_kh`→`pMa_kh`, `ma_hd`→`pMa_Hd`, `ma_kho`→`pMa_kho`, `ma_spct`→`pMa_spct`, `ma_bp`→`pMa_bp`, `loai_px`→`pLoai_px`, `loai_gd`→`pLoai_gd`, `ma_nt`→`pMa_Nt`, `ma_vt`→`pMa_vt`, `ma_nhvt`→`PMa_nhvt`, `tk_vt`→`ptk_vt`, `tk_du`→`pTk_Du`, `ma_lo`→`pMa_lo`, `ma_phi`→`pMa_phi`, `dvt`→`pDVT`
 *
 * Nguồn dữ liệu: `AsINRptBKX04`.
 */
final class Inrptbkx04Query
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

        return AsINRptBKX04::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1'),
            'pNgay2' => $this->val($q, 'ngay2'),
            'pGroupType' => $this->val($q, 'grouptype'),
            'pSoct1' => $this->val($q, 'soct1'),
            'pSoct2' => $this->val($q, 'soct2'),
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pMa_Hd' => $this->val($q, 'ma_hd'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_spct' => $this->val($q, 'ma_spct'),
            'pMa_bp' => $this->val($q, 'ma_bp'),
            'pLoai_px' => $this->val($q, 'loai_px'),
            'pLoai_gd' => $this->val($q, 'loai_gd'),
            'pMa_Nt' => $this->val($q, 'ma_nt'),
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'PMa_nhvt' => $this->val($q, 'ma_nhvt'),
            'ptk_vt' => $this->val($q, 'tk_vt'),
            'pTk_Du' => $this->val($q, 'tk_du'),
            'pMa_lo' => $this->val($q, 'ma_lo'),
            'pMa_phi' => $this->val($q, 'ma_phi'),
            'pDVT' => $this->val($q, 'dvt'),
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
