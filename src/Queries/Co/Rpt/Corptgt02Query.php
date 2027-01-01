<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Co\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsCORptGt02;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Corptgt02` — READ-ONLY (task 345).
 * Web `Co\Rpt\Corptgt02` (AbstractReport), SP `AsCORptGt02` (5 tham số).
 */
final class Corptgt02Query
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

        return AsCORptGt02::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->dateVal($q, 'ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2' => $this->dateVal($q, 'ngay2', now()->toDateString()),
            'pMa_SPCT' => trim((string) ($q['ma_s_p_c_t'] ?? '')),
            'pTk154' => trim((string) ($q['tk154'] ?? '')),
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
