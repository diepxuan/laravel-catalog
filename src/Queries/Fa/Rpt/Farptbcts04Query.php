<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS04;
use Illuminate\Support\Collection;

/**
 * Biến động TSCĐ FARptBCTS04 — READ-ONLY (task 250).
 * SP `asFARptBCTS04` (13 tham số).
 */
final class Farptbcts04Query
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

        return AsFARptBCTS04::call([
            'pMa_Cty' => $companyCode,
            'pNgay_dk' => $this->dateVal($q, 'ngay_dk', now()->startOfYear()->toDateString()),
            'pNgay_ck' => $this->dateVal($q, 'ngay_ck', now()->toDateString()),
            'pMa_ts' => $this->val($q, 'ma_ts'),
            'pMa_Nhts1' => $this->val($q, 'ma_nhts1'),
            'pMa_Nhts2' => $this->val($q, 'ma_nhts2'),
            'pMa_Nhts3' => $this->val($q, 'ma_nhts3'),
            'pMa_bpsd' => $this->val($q, 'ma_bpsd'),
            'pMa_phi' => $this->val($q, 'ma_phi'),
            'pMa_spct' => $this->val($q, 'ma_spct'),
            'pGroup1' => $this->val($q, 'group1'),
            'pGroup2' => $this->val($q, 'group2'),
            'pGroup3' => $this->val($q, 'group3'),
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

    private function val(array $q, string $key): string
    {
        return trim((string) ($q[$key] ?? ''));
    }

    private function dateVal(array $q, string $key, string $default): string
    {
        $v = $this->val($q, $key);

        return '' === $v ? $default : $v;
    }
}
