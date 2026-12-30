<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsF5GLRptNKC06;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Glrptf5nkc06` — READ-ONLY (task 489).
 *
 * Web `Gl\Rpt\Glrptf5nkc06` (extends AbstractReport), SP `AsF5GLRptNKC06`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Glrptf5nkc06Query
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

        return AsF5GLRptNKC06::call([
            'pMa_cty' => $companyCode,
            'pTk' => $this->val($q, 'tk'),
            'pTk_du' => $this->val($q, 'tk_du'),
            'pNgay_ct1' => $this->val($q, 'ngay_ct1') !== '' ? $this->val($q, 'ngay_ct1') : now()->startOfMonth()->toDateString(),
            'pNgay_ct2' => $this->val($q, 'ngay_ct2') !== '' ? $this->val($q, 'ngay_ct2') : now()->toDateString(),
            'pMa_Nt' => $this->val($q, 'ma_nt'),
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
