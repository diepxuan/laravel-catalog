<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCPT04;
use Illuminate\Support\Collection;

/**
 * KQHĐ kinh doanh theo kỳ GLRptBCPT04 — READ-ONLY (task 290).
 * SP `asGLRptBCPT04` (7 tham số: nam, thang1, thang2, quy_thang, mau, ma_bp).
 */
final class Glrptbcpt04Query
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

        return AsGLRptBCPT04::call([
            'pMa_Cty' => $companyCode,
            'pNam' => (int) ($q['nam'] ?? now()->year),
            'pThang1' => (int) ($q['thang1'] ?? 1),
            'pThang2' => (int) ($q['thang2'] ?? 12),
            'pQuyThang' => trim((string) ($q['quy_thang'] ?? '1')) ?: '1',
            'pMau' => trim((string) ($q['mau'] ?? '01')) ?: '01',
            'pMa_bp' => trim((string) ($q['ma_bp'] ?? '')),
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
}
