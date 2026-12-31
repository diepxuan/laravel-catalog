<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS05;
use Illuminate\Support\Collection;

/**
 * Tình hình TSCĐ 05 FARptBCTS05 — READ-ONLY (task 251).
 * SP `asFARptBCTS05` (6 tham số, lưu ý Ngay_Dk/Ngay_Ck viết hoa).
 */
final class Farptbcts05Query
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

        return AsFARptBCTS05::call([
            'pMa_Cty' => $companyCode,
            'pNgay_Dk' => $this->dateVal($q, 'ngay_dk', now()->startOfYear()->toDateString()),
            'pNgay_Ck' => $this->dateVal($q, 'ngay_ck', now()->toDateString()),
            'pMa_bpsd' => trim((string) ($q['ma_bpsd'] ?? '')),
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
