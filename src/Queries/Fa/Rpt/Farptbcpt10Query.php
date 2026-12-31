<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFARptBCPT10;
use Illuminate\Support\Collection;

/**
 * Phân tích TSCĐ/CCDC 10 FARptBCPT10 — READ-ONLY (task 249).
 * SP `asFARptBCPT10` (9 tham số; lưu ý `PTk_CP` chữ P hoa).
 */
final class Farptbcpt10Query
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

        return AsFARptBCPT10::call([
            'pMa_Cty' => $companyCode,
            'pNgay_dk' => $this->dateVal($q, 'ngay_dk', now()->startOfYear()->toDateString()),
            'pNgay_ck' => $this->dateVal($q, 'ngay_ck', now()->toDateString()),
            'pMa_bpsd' => trim((string) ($q['ma_bpsd'] ?? '')),
            'pMa_cc' => trim((string) ($q['ma_cc'] ?? '')),
            'pMa_phi' => trim((string) ($q['ma_phi'] ?? '')),
            'pMa_spct' => trim((string) ($q['ma_spct'] ?? '')),
            'pTk_PB' => trim((string) ($q['tk_pb'] ?? '')),
            'PTk_CP' => trim((string) ($q['tk_cp'] ?? '')),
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
