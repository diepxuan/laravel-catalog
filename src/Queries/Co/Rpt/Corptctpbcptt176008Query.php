<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Co\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsCoRptKHCPTT;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Corptctpbcptt176008` — READ-ONLY (task 503).
 * Web `Co\Rpt\Corptctpbcptt176008` (AbstractReport), SP `AsCoRptKHCPTT` (9 tham số).
 */
final class Corptctpbcptt176008Query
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

        return AsCoRptKHCPTT::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->dateVal($q, 'ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2' => $this->dateVal($q, 'ngay2', now()->toDateString()),
            'pMa_bpsd' => trim((string) ($q['ma_bpsd'] ?? '')),
            'pMa_cp' => trim((string) ($q['ma_cp'] ?? '')),
            'pTk_pb' => trim((string) ($q['tk_pb'] ?? '')),
            'pTk_cp' => trim((string) ($q['tk_cp'] ?? '')),
            'pMa_phi' => trim((string) ($q['ma_phi'] ?? '')),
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
