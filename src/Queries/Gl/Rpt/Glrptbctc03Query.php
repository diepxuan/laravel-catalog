<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTC03;
use Illuminate\Support\Collection;

/**
 * Báo cáo KQHĐ KINH DOANH `Glrptbctc03` — READ-ONLY (task 325).
 *
 * SP `asGLRptBCTC03` (10 tham số): `pMa_Cty, pQd_cdkt, pNgay_Ct1, pNgay_Ct2,
 * pNgay_Ct01, pNgay_Ct02, pMau, pMa_bp, pMa_Nt, pDest`.
 * Kỳ trước (Ngay_Ct01/Ct02) mặc định lùi 1 năm theo web.
 */
final class Glrptbctc03Query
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

        $from = $this->dateVal($q, 'ngay_ct1', now()->startOfMonth()->toDateString());
        $to = $this->dateVal($q, 'ngay_ct2', now()->toDateString());
        $prevFrom = $this->dateVal($q, 'ngay_ct01', (new \DateTimeImmutable($from))->modify('-1 year')->format('Y-m-d'));
        $prevTo = $this->dateVal($q, 'ngay_ct02', (new \DateTimeImmutable($to))->modify('-1 year')->format('Y-m-d'));

        return AsGLRptBCTC03::call([
            'pMa_Cty' => $companyCode,
            'pQd_cdkt' => trim((string) ($q['qd_cdkt'] ?? '')),
            'pNgay_Ct1' => $from,
            'pNgay_Ct2' => $to,
            'pNgay_Ct01' => $prevFrom,
            'pNgay_Ct02' => $prevTo,
            'pMau' => trim((string) ($q['mau'] ?? '01')) ?: '01',
            'pMa_bp' => trim((string) ($q['ma_bp'] ?? '')),
            'pMa_Nt' => trim((string) ($q['ma_nt'] ?? 'VND')) ?: 'VND',
            'pDest' => trim((string) ($q['dest'] ?? '')),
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
