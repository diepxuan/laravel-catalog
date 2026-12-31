<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCPT05;
use Illuminate\Support\Collection;

/**
 * So sánh thực hiện ngân sách GLRptBCPT05 — READ-ONLY (task 291).
 * SP `asGLRptBCPT05` (12 tham số).
 */
final class Glrptbcpt05Query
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

        $from = $this->dateVal($q, 'ngay1', now()->startOfMonth()->toDateString());
        $to = $this->dateVal($q, 'ngay2', now()->toDateString());

        return AsGLRptBCPT05::call([
            'pMa_cty' => $companyCode,
            'pNam' => (int) ($q['nam'] ?? date('Y', strtotime($from))),
            'pTK' => trim((string) ($q['tk'] ?? '')),
            'pMa_phi' => trim((string) ($q['ma_phi'] ?? '')),
            'pMa_BP' => trim((string) ($q['ma_bp'] ?? '')),
            'pMa_spct' => trim((string) ($q['ma_spct'] ?? '')),
            'pNgay1' => $from,
            'pNgay2' => $to,
            'pGroup1' => trim((string) ($q['group1'] ?? '')),
            'pGroup2' => trim((string) ($q['group2'] ?? '')),
            'pGroup3' => trim((string) ($q['group3'] ?? '')),
            'pGroup4' => trim((string) ($q['group4'] ?? '')),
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
