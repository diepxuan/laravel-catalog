<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptF5THX02;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Inrptf5thx02` — READ-ONLY (task 493).
 *
 * Web `In\Rpt\Inrptf5thx02` (extends AbstractReport), SP `AsINRptF5THX02`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Inrptf5thx02Query
{
    use ResolvesCompany;

    /**
     * @param array<string, mixed> $q
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsINRptF5THX02::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1') !== '' ? $this->val($q, 'ngay1') : now()->startOfMonth()->toDateString(),
            'pNgay2' => $this->val($q, 'ngay2') !== '' ? $this->val($q, 'ngay2') : now()->toDateString(),
            'pCtu1' => $this->val($q, 'ctu1'),
            'pCtu2' => $this->val($q, 'ctu2'),
            'pLoai_px' => $this->val($q, 'loai_px'),
            'pGroup' => $this->val($q, 'group') !== '' ? $this->val($q, 'group') : 'MA_KH',
            'pDetail' => $this->val($q, 'detail') !== '' ? $this->val($q, 'detail') : 'MA_VT',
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
            'pMa_spct' => $this->val($q, 'ma_spct'),
            'pMa_bp' => $this->val($q, 'ma_bp'),
            'pPSDC' => $this->val($q, 'psdc'),
            'pMa_NT' => $this->val($q, 'ma_nt'),
            'pTk_Du' => $this->val($q, 'tk_du'),
            'pNgoai_te' => $this->val($q, 'ngoai_te'),
            'pLoai_gd' => $this->val($q, 'loai_gd') !== '' ? $this->val($q, 'loai_gd') : '0',
        ]);
    }

    /**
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

    private function val(array $q, string $key): string
    {
        if (!isset($q[$key])) {
            return '';
        }

        return trim((string) $q[$key]);
    }
}
