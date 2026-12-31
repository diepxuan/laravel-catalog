<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Co\Proc;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGetcolk;
use Illuminate\Support\Collection;

/**
 * Nhập phát sinh lũy kế COLK — READ-ONLY (task 532).
 * Web `Co\Proc\Colk`; SP `asGetcolk` (6 tham số).
 */
final class ColkQuery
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

        return AsGetcolk::call([
            'pMa_cty'  => $companyCode,
            'pNam'     => (int) ($q['nam'] ?? now()->year),
            'pThang'   => (int) ($q['thang'] ?? now()->month),
            'pMa_spct' => trim((string) ($q['ma_spct'] ?? '')),
            'pTk'      => trim((string) ($q['tk'] ?? '')),
            'pTk_du'   => trim((string) ($q['tk_du'] ?? '')),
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
