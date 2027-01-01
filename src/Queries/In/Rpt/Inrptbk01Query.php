<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptBK01;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Inrptbk01` — READ-ONLY (task 092).
 * Web `In\Rpt\Inrptbk01` (AbstractReport), SP `AsINRptBK01` (5 tham số).
 */
final class Inrptbk01Query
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

        return AsINRptBK01::call([
            'pMa_cty' => $companyCode,
            'pNam' => trim((string) ($q['nam'] ?? '')),
            'pThang' => trim((string) ($q['thang'] ?? '')),
            'pMa_vt' => trim((string) ($q['ma_vt'] ?? '')),
            'pMa_kho' => trim((string) ($q['ma_kho'] ?? '')),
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
