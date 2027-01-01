<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTC04;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Glrptbctc04` — READ-ONLY (task 326).
 * Web `Gl\Rpt\Glrptbctc04` (AbstractReport), SP `AsGLRptBCTC04` (8 tham số).
 */
final class Glrptbctc04Query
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

        return AsGLRptBCTC04::call([
            'pMa_cty' => $companyCode,
            'pQd_cdkt' => trim((string) ($q['qd_cdkt'] ?? '')),
            'pNgay_Ct1' => $this->dateVal($q, 'ngay_ct1', now()->startOfMonth()->toDateString()),
            'pNgay_Ct2' => $this->dateVal($q, 'ngay_ct2', now()->toDateString()),
            'pNgay_Ct01' => $this->dateVal($q, 'ngay_ct01', now()->startOfMonth()->toDateString()),
            'pNgay_Ct02' => $this->dateVal($q, 'ngay_ct02', now()->toDateString()),
            'pMau' => trim((string) ($q['mau'] ?? '')),
            'pMa_nt' => trim((string) ($q['ma_nt'] ?? '')),
        ]);
    }

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        return null === $first ? [] : array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    private function dateVal(array $q, string $key, string $default): string
    {
        $v = trim((string) ($q[$key] ?? ''));

        return '' === $v ? $default : $v;
    }
}
