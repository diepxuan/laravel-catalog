<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSORptLaiLoHopDong;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Sorptlailohopdong` — READ-ONLY (task 497).
 *
 * Web `So\Rpt\Sorptlailohopdong` (extends AbstractReport), SP `AsSORptLaiLoHopDong`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class SorptlailohopdongQuery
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

        return AsSORptLaiLoHopDong::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1') !== '' ? $this->val($q, 'ngay1') : now()->startOfMonth()->toDateString(),
            'pNgay2' => $this->val($q, 'ngay2') !== '' ? $this->val($q, 'ngay2') : now()->toDateString(),
            'pMa_hd' => $this->val($q, 'ma_hd'),
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pTk_DT' => $this->val($q, 'tk_dt'),
            'pTkDu_DT' => $this->val($q, 'tkdu_dt'),
            'pPsNc_DT' => $this->val($q, 'psnc_dt'),
            'pTk_CP' => $this->val($q, 'tk_cp'),
            'pTkDu_CP' => $this->val($q, 'tkdu_cp'),
            'pPsNc_CP' => $this->val($q, 'psnc_cp'),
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
