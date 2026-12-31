<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTC01;
use Illuminate\Support\Collection;

/**
 * Báo cáo BẢNG CÂN ĐỐI SỐ PHÁT SINH `Glrptbctc01` — READ-ONLY (task 323).
 *
 * SP `asGLRptBCTC01` (7 tham số): `pMa_cty, Ngay_ct1, Ngay_ct2, pTk, pBac_tk, pTk_sc, pMa_nt`.
 * Lưu ý key `Ngay_ct1`/`Ngay_ct2` viết hoa chữ N.
 */
final class Glrptbctc01Query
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

        return AsGLRptBCTC01::call([
            'pMa_cty' => $companyCode,
            'Ngay_ct1' => $this->dateVal($q, 'ngay_ct1', now()->startOfMonth()->toDateString()),
            'Ngay_ct2' => $this->dateVal($q, 'ngay_ct2', now()->toDateString()),
            'pTk' => trim((string) ($q['tk'] ?? '')),
            'pBac_tk' => (int) ($q['bac_tk'] ?? 0),
            'pTk_sc' => (int) ($q['tk_sc'] ?? 0),
            'pMa_nt' => trim((string) ($q['ma_nt'] ?? '')),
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
