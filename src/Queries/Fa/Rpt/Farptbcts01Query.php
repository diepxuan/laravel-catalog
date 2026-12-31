<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS01;
use Illuminate\Support\Collection;

/**
 * Thẻ tài sản FARptBCTS01 — READ-ONLY (task 128).
 * SP `asFARptBCTS01` (4 tham số: pMa_Cty, pNgay, pMa_ts, pMa_ts_all).
 */
final class Farptbcts01Query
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

        return AsFARptBCTS01::call([
            'pMa_Cty' => $companyCode,
            'pNgay' => $this->dateVal($q, 'ngay', now()->toDateString()),
            'pMa_ts' => trim((string) ($q['ma_ts'] ?? '')),
            'pMa_ts_all' => trim((string) ($q['ma_ts_all'] ?? '')),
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
