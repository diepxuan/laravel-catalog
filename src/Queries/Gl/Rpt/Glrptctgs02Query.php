<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptCTGS02;
use Illuminate\Support\Collection;

/**
 * Chứng từ ghi sổ GLRptCTGS02 — READ-ONLY (task 304).
 * SP `asGLRptCTGS02` (5 tham số: ma_cty, Ngay_ct1, Ngay_ct2, pCtu1, pCtu2).
 */
final class Glrptctgs02Query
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

        return AsGLRptCTGS02::call([
            'pMa_cty' => $companyCode,
            'pNgay_ct1' => $this->dateVal($q, 'ngay_ct1', now()->startOfMonth()->toDateString()),
            'pNgay_ct2' => $this->dateVal($q, 'ngay_ct2', now()->toDateString()),
            'pCtu1' => trim((string) ($q['ctu1'] ?? '')),
            'pCtu2' => trim((string) ($q['ctu2'] ?? '')),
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
