<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSORptBK02;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Sorptbk02` — READ-ONLY (task 059).
 * Web `So\Rpt\Sorptbk02` (AbstractReport), SP `AsSORptBK02` (30 tham số).
 */
final class Sorptbk02Query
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

        return AsSORptBK02::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->dateVal($q, 'ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2' => $this->dateVal($q, 'ngay2', now()->toDateString()),
            'pMa_ct' => trim((string) ($q['ma_ct'] ?? '')),
            'pTrang_thai' => trim((string) ($q['trang_thai'] ?? '')),
            'pMa_kh' => trim((string) ($q['ma_kh'] ?? '')),
            'pMa_nhkh' => trim((string) ($q['ma_nhkh'] ?? '')),
            'pMa_vt' => trim((string) ($q['ma_vt'] ?? '')),
            'pMa_nhvt' => trim((string) ($q['ma_nhvt'] ?? '')),
            'pMa_kho' => trim((string) ($q['ma_kho'] ?? '')),
            'pMa_vitri' => trim((string) ($q['ma_vitri'] ?? '')),
            'pMa_lo' => trim((string) ($q['ma_lo'] ?? '')),
            'pMa_httt' => trim((string) ($q['ma_httt'] ?? '')),
            'pMa_TT' => trim((string) ($q['ma_tt'] ?? '')),
            'pMa_bp' => trim((string) ($q['ma_bp'] ?? '')),
            'pMa_nvkd' => trim((string) ($q['ma_nvkd'] ?? '')),
            'pMa_spct' => trim((string) ($q['ma_spct'] ?? '')),
            'pMa_nt' => trim((string) ($q['ma_nt'] ?? '')),
            'pMa_hd' => trim((string) ($q['ma_hd'] ?? '')),
            'pMa_nhhd' => trim((string) ($q['ma_nhhd'] ?? '')),
            'pSoct1' => trim((string) ($q['soct1'] ?? '')),
            'pSoct2' => trim((string) ($q['soct2'] ?? '')),
            'pMa_plkh1' => trim((string) ($q['ma_plkh1'] ?? '')),
            'pMa_plkh2' => trim((string) ($q['ma_plkh2'] ?? '')),
            'pMa_plkh3' => trim((string) ($q['ma_plkh3'] ?? '')),
            'pMa_plvt1' => trim((string) ($q['ma_plvt1'] ?? '')),
            'pMa_plvt2' => trim((string) ($q['ma_plvt2'] ?? '')),
            'pMa_plvt3' => trim((string) ($q['ma_plvt3'] ?? '')),
            'pGroupType' => trim((string) ($q['group_type'] ?? '')),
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
