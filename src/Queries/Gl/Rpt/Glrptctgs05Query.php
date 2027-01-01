<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptCTGS05;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Glrptctgs05` — READ-ONLY (task 306).
 * Web `Gl\Rpt\Glrptctgs05` (AbstractReport), SP `AsGLRptCTGS05` (24 tham số).
 */
final class Glrptctgs05Query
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

        return AsGLRptCTGS05::call([
            'pMa_cty' => $companyCode,
            'pngay_ct1' => $this->dateVal($q, 'ngay_ct1', now()->startOfMonth()->toDateString()),
            'pngay_ct2' => $this->dateVal($q, 'ngay_ct2', now()->toDateString()),
            'pngay_lo1' => $this->dateVal($q, 'ngay_lo1', now()->startOfMonth()->toDateString()),
            'pngay_lo2' => $this->dateVal($q, 'ngay_lo2', now()->toDateString()),
            'pma_ct' => trim((string) ($q['ma_ct'] ?? '')),
            'ptk' => trim((string) ($q['tk'] ?? '')),
            'ptk_du' => trim((string) ($q['tk_du'] ?? '')),
            'pnhom_kh' => trim((string) ($q['nhom_kh'] ?? '')),
            'pma_plkh1' => trim((string) ($q['ma_plkh1'] ?? '')),
            'pma_plkh2' => trim((string) ($q['ma_plkh2'] ?? '')),
            'pma_plkh3' => trim((string) ($q['ma_plkh3'] ?? '')),
            'pma_kh' => trim((string) ($q['ma_kh'] ?? '')),
            'pso_ct1' => trim((string) ($q['so_ct1'] ?? '')),
            'pso_ct2' => trim((string) ($q['so_ct2'] ?? '')),
            'pso_lo1' => trim((string) ($q['so_lo1'] ?? '')),
            'pso_lo2' => trim((string) ($q['so_lo2'] ?? '')),
            'pma_nt' => trim((string) ($q['ma_nt'] ?? '')),
            'pma_hd' => trim((string) ($q['ma_hd'] ?? '')),
            'pma_phi' => trim((string) ($q['ma_phi'] ?? '')),
            'pdien_giai' => trim((string) ($q['dien_giai'] ?? '')),
            'pma_bp' => trim((string) ($q['ma_bp'] ?? '')),
            'pma_spct' => trim((string) ($q['ma_spct'] ?? '')),
            'pma_ku' => trim((string) ($q['ma_ku'] ?? '')),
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
