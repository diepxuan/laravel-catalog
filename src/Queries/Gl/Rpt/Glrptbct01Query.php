<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT01;
use Illuminate\Support\Collection;

/**
 * Bảng kê hoá đơn mua vào GLRptBCT01 — READ-ONLY (task 292).
 * SP `asGLRptBCT01` (8 tham số).
 */
final class Glrptbct01Query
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

        return AsGLRptBCT01::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->dateVal($q, 'ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2' => $this->dateVal($q, 'ngay2', now()->toDateString()),
            'pThue_suat' => (int) ($q['thue_suat'] ?? 0),
            'pTk_thue' => trim((string) ($q['tk_thue'] ?? '')),
            'pTk_du' => trim((string) ($q['tk_du'] ?? '')),
            'pMa_bp' => trim((string) ($q['ma_bp'] ?? '')),
            'pMau_bc' => (int) ($q['mau_bc'] ?? 0),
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
