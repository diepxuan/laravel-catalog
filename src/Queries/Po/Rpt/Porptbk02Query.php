<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Po\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsPORptBK02;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Porptbk02` — READ-ONLY (task 073).
 * Web `Po\Rpt\Porptbk02` (AbstractReport), SP `AsPORptBK02` (29 tham số).
 */
final class Porptbk02Query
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

        return AsPORptBK02::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->dateVal($q, 'ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2' => $this->dateVal($q, 'ngay2', now()->toDateString()),
            'pTrang_thai' => trim((string) ($q['trang_thai'] ?? '')),
            'pMa_kh' => trim((string) ($q['ma_kh'] ?? '')),
            'pMa_nhkh' => trim((string) ($q['ma_nhkh'] ?? '')),
            'pMa_vt' => trim((string) ($q['ma_vt'] ?? '')),
            'pMa_nhvt' => trim((string) ($q['ma_nhvt'] ?? '')),
            'pMa_kho' => trim((string) ($q['ma_kho'] ?? '')),
            'pMa_bp' => trim((string) ($q['ma_bp'] ?? '')),
            'pMa_nt' => trim((string) ($q['ma_nt'] ?? '')),
            'pMa_hd' => trim((string) ($q['ma_hd'] ?? '')),
            'pSoct1' => trim((string) ($q['soct1'] ?? '')),
            'pSoct2' => trim((string) ($q['soct2'] ?? '')),
            'pMa_plkh1' => trim((string) ($q['ma_plkh1'] ?? '')),
            'pMa_plkh2' => trim((string) ($q['ma_plkh2'] ?? '')),
            'pMa_plkh3' => trim((string) ($q['ma_plkh3'] ?? '')),
            'pGroupType' => trim((string) ($q['group_type'] ?? '')),
            'pMa_ct' => trim((string) ($q['ma_ct'] ?? '')),
            'pMa_nhhd' => trim((string) ($q['ma_nhhd'] ?? '')),
            'pMa_plvt1' => trim((string) ($q['ma_plvt1'] ?? '')),
            'pMa_plvt2' => trim((string) ($q['ma_plvt2'] ?? '')),
            'pMa_plvt3' => trim((string) ($q['ma_plvt3'] ?? '')),
            'pMa_vitri' => trim((string) ($q['ma_vitri'] ?? '')),
            'pMa_lo' => trim((string) ($q['ma_lo'] ?? '')),
            'pMa_httt' => trim((string) ($q['ma_httt'] ?? '')),
            'pMa_TT' => trim((string) ($q['ma_tt'] ?? '')),
            'pMa_spct' => trim((string) ($q['ma_spct'] ?? '')),
            'pMa_Phi' => trim((string) ($q['ma_phi'] ?? '')),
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
