<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptF5CT01;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Inrptf5ct01` — READ-ONLY (task 499).
 *
 * Web `In\Rpt\Inrptf5ct01` (extends AbstractReport), SP `AsINRptF5CT01`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Inrptf5ct01Query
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

        return AsINRptF5CT01::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1') !== '' ? $this->val($q, 'ngay1') : now()->startOfMonth()->toDateString(),
            'pNgay2' => $this->val($q, 'ngay2') !== '' ? $this->val($q, 'ngay2') : now()->toDateString(),
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_khon' => $this->val($q, 'ma_khon'),
            'pMa_vitri' => $this->val($q, 'ma_vitri'),
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pMa_bp' => $this->val($q, 'ma_bp'),
            'pMa_hd' => $this->val($q, 'ma_hd'),
            'pTk_du' => $this->val($q, 'tk_du'),
            'pMa_ct' => $this->val($q, 'ma_ct'),
            'pNxt' => $this->val($q, 'nxt') !== '' ? $this->val($q, 'nxt') : '2',
            'pPSDC' => $this->val($q, 'psdc'),
            'pMa_nhkh' => $this->val($q, 'ma_nhkh'),
            'pMa_dangnx' => $this->val($q, 'ma_dangnx'),
            'pMa_nhvt' => $this->val($q, 'ma_nhvt'),
            'pTk_vt' => $this->val($q, 'tk_vt'),
            'pMa_spct' => $this->val($q, 'ma_spct'),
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
