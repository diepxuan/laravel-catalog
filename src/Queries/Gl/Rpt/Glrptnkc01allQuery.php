<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC01;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Glrptnkc01all` — READ-ONLY (task 330).
 * Web `Gl\Rpt\Glrptnkc01all` (AbstractReport), SP `AsGLRptNKC01` (6 tham số).
 */
final class Glrptnkc01allQuery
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

        return AsGLRptNKC01::call([
            'pMa_cty' => $companyCode,
            'pNgay_Ct1' => $this->dateVal($q, 'ngay_ct1', now()->startOfMonth()->toDateString()),
            'pNgay_Ct2' => $this->dateVal($q, 'ngay_ct2', now()->toDateString()),
            'pTk' => trim((string) ($q['tk'] ?? '')),
            'pMa_Nt' => trim((string) ($q['ma_nt'] ?? '')),
            'pStt_dong_nkc' => trim((string) ($q['stt_dong_nkc'] ?? '')),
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
