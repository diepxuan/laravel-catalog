<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptTHN02;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Inrptthn02` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `In\Rpt\Inrptthn02` (extends `AbstractReport`) và API
 * `Api\V1\In\Rpt\Inrptthn02Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay1`→`pNgay1`, `ngay2`→`pNgay2`, `ctu1`→`pCtu1`, `ctu2`→`pCtu2`, `group`→`pGroup`, `detail`→`pDetail`, `ma_kh`→`pMa_kh`, `ma_nhkh`→`pMa_NhKH`, `ma_plkh1`→`pMa_PLKH1`, `ma_plkh2`→`pMa_PLKH2`, `ma_plkh3`→`pMa_PLKH3`, `loai_pn`→`pLoai_pn`, `loai_gd`→`pLoai_gd`, `ma_hd`→`pMa_Hd`, `ma_vt`→`pMa_vt`, `ma_kho`→`pMa_kho`, `ma_vitri`→`pMa_vitri`, `ma_bp`→`pMa_bp`, `ma_spct`→`pMa_spct`, `tk_vt`→`pTK_VT`, `tk_du`→`pTk_Du`, `nhom_vt`→`pNhom_VT`, `psdc`→`pPSDC`, `ma_nx`→`pMa_nx`, `ma_lo`→`pMa_lo`, `ma_phi`→`pMa_phi`, `ma_nt`→`pMa_NT`, `dvt`→`pDVT`
 *
 * Nguồn dữ liệu: `AsINRptTHN02`.
 */
final class Inrptthn02Query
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

        return AsINRptTHN02::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1'),
            'pNgay2' => $this->val($q, 'ngay2'),
            'pCtu1' => $this->val($q, 'ctu1'),
            'pCtu2' => $this->val($q, 'ctu2'),
            'pGroup' => $this->val($q, 'group'),
            'pDetail' => $this->val($q, 'detail'),
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pMa_NhKH' => $this->val($q, 'ma_nhkh'),
            'pMa_PLKH1' => $this->val($q, 'ma_plkh1'),
            'pMa_PLKH2' => $this->val($q, 'ma_plkh2'),
            'pMa_PLKH3' => $this->val($q, 'ma_plkh3'),
            'pLoai_pn' => $this->val($q, 'loai_pn'),
            'pLoai_gd' => $this->val($q, 'loai_gd'),
            'pMa_Hd' => $this->val($q, 'ma_hd'),
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_vitri' => $this->val($q, 'ma_vitri'),
            'pMa_bp' => $this->val($q, 'ma_bp'),
            'pMa_spct' => $this->val($q, 'ma_spct'),
            'pTK_VT' => $this->val($q, 'tk_vt'),
            'pTk_Du' => $this->val($q, 'tk_du'),
            'pNhom_VT' => $this->val($q, 'nhom_vt'),
            'pPSDC' => $this->val($q, 'psdc'),
            'pMa_nx' => $this->val($q, 'ma_nx'),
            'pMa_lo' => $this->val($q, 'ma_lo'),
            'pMa_phi' => $this->val($q, 'ma_phi'),
            'pMa_NT' => $this->val($q, 'ma_nt'),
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
    private function val(array $q, string $key): string
    {
        // Task 616 (API doi xung AbstractReport::normalizePayload): SP report
        // loc theo mau `(@p = '' OR col = @p)`; NULL khien `NULL = ''` ->
        // UNKNOWN va SP loai toan bo dong chi tiet (chi con dong tong).
        // Mac dinh Simba la chuoi rong '' = "tat ca" -> ep null/thieu thanh ''.
        if (!isset($q[$key])) {
            return '';
        }

        return trim((string) $q[$key]);
    }
}
