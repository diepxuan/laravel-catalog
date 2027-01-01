<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptCD02;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Inrptcd02` — READ-ONLY (task 108).
 * Web `In\Rpt\Inrptcd02` (AbstractReport), SP `AsINRptCD02` (13 tham số).
 */
final class Inrptcd02Query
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

        return AsINRptCD02::call([
            'pMa_cty' => $companyCode,
            'pMa_vt' => trim((string) ($q['ma_vt'] ?? '')),
            'pMa_kho' => trim((string) ($q['ma_kho'] ?? '')),
            'pMa_vitri' => trim((string) ($q['ma_vitri'] ?? '')),
            'pTk_vt' => trim((string) ($q['tk_vt'] ?? '')),
            'pMa_nhvt' => trim((string) ($q['ma_nhvt'] ?? '')),
            'pNgay' => $this->dateVal($q, 'ngay', now()->startOfMonth()->toDateString()),
            'pDVT' => trim((string) ($q['d_v_t'] ?? '')),
            'pNgoai_te' => trim((string) ($q['ngoai_te'] ?? '')),
            'pDk_Ck' => trim((string) ($q['dk_ck'] ?? '')),
            'pMa_lo' => trim((string) ($q['ma_lo'] ?? '')),
            'pQuaToiThieu' => trim((string) ($q['qua_toi_thieu'] ?? '')),
            'pQuaToiDa' => trim((string) ($q['qua_toi_da'] ?? '')),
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
