<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC02;
use Illuminate\Support\Collection;

/**
 * Sổ nhật ký chung GLRptNKC02 — READ-ONLY (task 332).
 * SP `asGLRptNKC02` (4 tham số: ma_cty, Ngay_ct1, Ngay_ct2, pMa_Nt).
 */
final class Glrptnkc02Query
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

        return AsGLRptNKC02::call([
            'pMa_cty' => $companyCode,
            'pNgay_ct1' => $this->dateVal($q, 'ngay_ct1', now()->startOfMonth()->toDateString()),
            'pNgay_ct2' => $this->dateVal($q, 'ngay_ct2', now()->toDateString()),
            'pMa_Nt' => trim((string) ($q['ma_nt'] ?? 'VND')) ?: 'VND',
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
