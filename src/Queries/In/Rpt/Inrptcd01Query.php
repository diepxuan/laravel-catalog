<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptCD01;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Inrptcd01` — READ-ONLY (task 231).
 * Web `In\Rpt\Inrptcd01` (AbstractReport), SP `AsINRptCD01` (15 tham số).
 */
final class Inrptcd01Query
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

        return AsINRptCD01::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->dateVal($q, 'ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2' => $this->dateVal($q, 'ngay2', now()->toDateString()),
            'pLoai_bc' => trim((string) ($q['loai_bc'] ?? '')),
            'pMa_vt' => trim((string) ($q['ma_vt'] ?? '')),
            'pTk_vt' => trim((string) ($q['tk_vt'] ?? '')),
            'pMa_nhvt' => trim((string) ($q['ma_nhvt'] ?? '')),
            'pMa_kho' => trim((string) ($q['ma_kho'] ?? '')),
            'pMa_vitri' => trim((string) ($q['ma_vitri'] ?? '')),
            'pma_plvt1' => trim((string) ($q['ma_plvt1'] ?? '')),
            'pma_plvt2' => trim((string) ($q['ma_plvt2'] ?? '')),
            'pma_plvt3' => trim((string) ($q['ma_plvt3'] ?? '')),
            'pDVT' => trim((string) ($q['d_v_t'] ?? '')),
            'pPSDC' => trim((string) ($q['p_s_d_c'] ?? '')),
            'pNgoai_te' => trim((string) ($q['ngoai_te'] ?? '')),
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
