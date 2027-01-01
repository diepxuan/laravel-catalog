<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Po\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsPORptTH02;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Porptth02` — READ-ONLY (task 066).
 * Web `Po\Rpt\Porptth02` (AbstractReport), SP `AsPORptTH02` (8 tham số).
 */
final class Porptth02Query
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

        return AsPORptTH02::call([
            'pMa_cty' => $companyCode,
            'pLoai' => trim((string) ($q['loai'] ?? 'THANG')) ?: 'THANG',
            'pMa_ct' => trim((string) ($q['ma_ct'] ?? '')),
            'pThang' => (int) ($q['thang'] ?? 1),
            'pNam' => (int) ($q['nam'] ?? now()->year),
            'pSo_ky' => (int) ($q['so_ky'] ?? 1),
            'pMa_nt' => trim((string) ($q['ma_nt'] ?? '')),
            'pIs_nt' => trim((string) ($q['is_nt'] ?? '0')) ?: '0',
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
