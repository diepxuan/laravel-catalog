<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS09;
use Illuminate\Support\Collection;

/**
 * Tình hình TSCĐ/CCDC 09 FARptBCTS09 — READ-ONLY (task 118).
 * SP `asFARptBCTS09` (7 tham số, pLoai int).
 */
final class Farptbcts09Query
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

        return AsFARptBCTS09::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->dateVal($q, 'ngay1', now()->startOfYear()->toDateString()),
            'pNgay2' => $this->dateVal($q, 'ngay2', now()->toDateString()),
            'pMa_tscd' => trim((string) ($q['ma_tscd'] ?? '')),
            'pMa_cc' => trim((string) ($q['ma_cc'] ?? '')),
            'pMa_bpsd' => trim((string) ($q['ma_bpsd'] ?? '')),
            'pLoai' => (int) ($q['loai'] ?? 0),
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
