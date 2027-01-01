<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCCDTf02;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Glrptbctccdtf02` — READ-ONLY (task 295).
 * Web `Gl\Rpt\Glrptbctccdtf02` (AbstractReport), SP `AsGLRptBCTCCDTf02` (3 tham số).
 */
final class Glrptbctccdtf02Query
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

        return AsGLRptBCTCCDTf02::call([
            'pMa_cty' => $companyCode,
            'pTk' => trim((string) ($q['tk'] ?? '')),
            'pMa_spct' => trim((string) ($q['ma_spct'] ?? '')),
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
