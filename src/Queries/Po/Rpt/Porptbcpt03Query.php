<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Po\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsPORptBCPT03;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Porptbcpt03` — READ-ONLY (task 067).
 *
 * Web `Po\Rpt\Porptbcpt03` (extends AbstractReport), SP `AsPORptBCPT03`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Porptbcpt03Query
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

        return AsPORptBCPT03::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1'),
            'pNgay2' => $this->val($q, 'ngay2'),
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pMa_nhkh' => $this->val($q, 'ma_nhkh'),
            'pMa_plkh1' => $this->val($q, 'ma_plkh1'),
            'pMa_plkh2' => $this->val($q, 'ma_plkh2'),
            'pMa_plkh3' => $this->val($q, 'ma_plkh3'),
            'pMa_hd' => $this->val($q, 'ma_hd'),
            'pMa_nhhd' => $this->val($q, 'ma_nhhd'),
            'pMa_HTTT' => $this->val($q, 'ma_htt'),
            'pMa_tt' => $this->val($q, 'ma_tt'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_vitri' => $this->val($q, 'ma_vitri'),
            'pMa_lo' => $this->val($q, 'ma_lo'),
            'pMa_phi' => $this->val($q, 'ma_phi'),
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pMa_nhvt' => $this->val($q, 'ma_nhvt'),
            'pMa_plvt1' => $this->val($q, 'ma_plvt1'),
            'pMa_plvt2' => $this->val($q, 'ma_plvt2'),
            'pMa_plvt3' => $this->val($q, 'ma_plvt3'),
            'pMa_spct' => $this->val($q, 'ma_spct'),
            // Web default pTra_lai='1' -> BIT 1.
            'pTra_lai' => (isset($q['tra_lai']) && '' !== trim((string) $q['tra_lai']))
                ? ('1' === trim((string) $q['tra_lai']) ? 1 : 0)
                : 1,
            'pMa_Nt' => $this->val($q, 'ma_nt'),
            'pGroup' => $this->val($q, 'group') !== '' ? $this->val($q, 'group') : 'MA_KH',
            'pDetail' => $this->val($q, 'detail') !== '' ? $this->val($q, 'detail') : 'MA_VT',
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
