<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCCDTf03A;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Glrptbctccdtf03a` — READ-ONLY (task 296).
 * Web `Gl\Rpt\Glrptbctccdtf03a` (AbstractReport), SP `AsGLRptBCTCCDTf03A` (10 tham số).
 */
final class Glrptbctccdtf03aQuery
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

        return AsGLRptBCTCCDTf03A::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->dateVal($q, 'ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2' => $this->dateVal($q, 'ngay2', now()->toDateString()),
            'pTk_xl' => trim((string) ($q['tk_xl'] ?? '')),
            'pTk_tb' => trim((string) ($q['tk_tb'] ?? '')),
            'pTk_bt' => trim((string) ($q['tk_bt'] ?? '')),
            'pTk_ql' => trim((string) ($q['tk_ql'] ?? '')),
            'pTk_tv' => trim((string) ($q['tk_tv'] ?? '')),
            'pTk_khac' => trim((string) ($q['tk_khac'] ?? '')),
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
