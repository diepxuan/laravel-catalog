<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCPT02;
use Illuminate\Support\Collection;

/**
 * Báo cáo BCPT02 — READ-ONLY (task 288).
 * SP `asGLRptBCPT02` (5 tham số). Lưu ý `pMaNt` KHÔNG gạch dưới.
 */
final class Glrptbcpt02Query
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

        return AsGLRptBCPT02::call([
            'pMa_cty' => $companyCode,
            'pTk' => trim((string) ($q['tk'] ?? '')),
            'pNgay1' => $this->dateVal($q, 'ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2' => $this->dateVal($q, 'ngay2', now()->toDateString()),
            'pMaNt' => trim((string) ($q['ma_nt'] ?? 'VND')) ?: 'VND',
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
