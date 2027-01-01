<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Co\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsCoGetDMCPTT;
use Illuminate\Support\Collection;

/**
 * Ngừng phân bổ chi phí trả trước CoNgungKHCPTT — READ-ONLY (task 505).
 * Cùng SP `asCoGetDMCPTT` nhưng `pThoi_kh=1`.
 */
final class Congungkhcptt171508Query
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

        return AsCoGetDMCPTT::call([
            'pMa_cty' => $companyCode,
            'pMa_cptt' => trim((string) ($q['ma_cptt'] ?? '')),
            'pThoi_kh' => 1,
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
