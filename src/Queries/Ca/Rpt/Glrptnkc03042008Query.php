<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Ca\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC03;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Glrptnkc03042008` — READ-ONLY (task 333).
 * Web `Ca\Rpt\Glrptnkc03042008` (AbstractReport), SP `AsGLRptNKC03` (7 tham số).
 */
final class Glrptnkc03042008Query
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

        return AsGLRptNKC03::call([
            'pMa_cty' => $companyCode,
            'pNgay_Ct1' => $this->dateVal($q, 'ngay_ct1', now()->startOfMonth()->toDateString()),
            'pNgay_Ct2' => $this->dateVal($q, 'ngay_ct2', now()->toDateString()),
            'pTk_List' => trim((string) ($q['tk_list'] ?? '')),
            'pTkdu_List' => trim((string) ($q['tkdu_list'] ?? '')),
            'pMa_Bp' => trim((string) ($q['ma_bp'] ?? '')),
            'pMa_Nt' => trim((string) ($q['ma_nt'] ?? '')),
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
