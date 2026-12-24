<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptTHX02;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Inrptthx02` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `In\Rpt\Inrptthx02` (extends `AbstractReport`) và API
 * `Api\V1\In\Rpt\Inrptthx02Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay1`→`pNgay1`, `ngay2`→`pNgay2`, `ctu1`→`pCtu1`, `ctu2`→`pCtu2`, `loai_px`→`pLoai_px`, `loai_gd`→`pLoai_gd`, `group`→`pGroup`, `detail`→`pDetail`, `ma_kh`→`pMa_kh`, `ma_nhkh`→`pMa_nhkh`, `ma_hd`→`pMa_Hd`, `ma_dangnx`→`pMa_dangnx`, `ma_kho`→`pMa_kho`, `ma_khon`→`pMa_khon`, `ma_vitri`→`pMa_vitri`, `ma_vt`→`pMa_vt`, `nhom_vt`→`pNhom_VT`, `tk_vt`→`pTK_VT`, `ma_bp`→`pMa_bp`, `psdc`→`pPSDC`, `ma_nt`→`pMa_NT`, `tk_du`→`pTk_Du`, `ma_lo`→`pMa_lo`, `ma_phi`→`pMa_phi`, `ngoai_te`→`pNgoai_te`, `ma_spct`→`pMa_spct`, `dvt`→`pDVT`
 *
 * Nguồn dữ liệu: `AsINRptTHX02`.
 */
final class Inrptthx02Query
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

        return AsINRptTHX02::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1'),
            'pNgay2' => $this->val($q, 'ngay2'),
            'pCtu1' => $this->val($q, 'ctu1'),
            'pCtu2' => $this->val($q, 'ctu2'),
            'pLoai_px' => $this->val($q, 'loai_px'),
            'pLoai_gd' => $this->val($q, 'loai_gd'),
            'pGroup' => $this->val($q, 'group'),
            'pDetail' => $this->val($q, 'detail'),
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pMa_nhkh' => $this->val($q, 'ma_nhkh'),
            'pMa_Hd' => $this->val($q, 'ma_hd'),
            'pMa_dangnx' => $this->val($q, 'ma_dangnx'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_khon' => $this->val($q, 'ma_khon'),
            'pMa_vitri' => $this->val($q, 'ma_vitri'),
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pNhom_VT' => $this->val($q, 'nhom_vt'),
            'pTK_VT' => $this->val($q, 'tk_vt'),
            'pMa_bp' => $this->val($q, 'ma_bp'),
            'pPSDC' => $this->val($q, 'psdc'),
            'pMa_NT' => $this->val($q, 'ma_nt'),
            'pTk_Du' => $this->val($q, 'tk_du'),
            'pMa_lo' => $this->val($q, 'ma_lo'),
            'pMa_phi' => $this->val($q, 'ma_phi'),
            'pNgoai_te' => $this->val($q, 'ngoai_te'),
            'pMa_spct' => $this->val($q, 'ma_spct'),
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
