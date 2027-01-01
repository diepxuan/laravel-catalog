<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSORptTH01;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Sorptth01` — READ-ONLY (task 048).
 * Web `So\Rpt\Sorptth01` (AbstractReport), SP `AsSORptTH01` (31 tham số).
 */
final class Sorptth01Query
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

        return AsSORptTH01::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->dateVal($q, 'ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2' => $this->dateVal($q, 'ngay2', now()->toDateString()),
            'pMa_kh' => trim((string) ($q['ma_kh'] ?? '')),
            'pMa_nhkh' => trim((string) ($q['ma_nhkh'] ?? '')),
            'pMa_plkh1' => trim((string) ($q['ma_plkh1'] ?? '')),
            'pMa_plkh2' => trim((string) ($q['ma_plkh2'] ?? '')),
            'pMa_plkh3' => trim((string) ($q['ma_plkh3'] ?? '')),
            'pMa_plvt1' => trim((string) ($q['ma_plvt1'] ?? '')),
            'pMa_plvt2' => trim((string) ($q['ma_plvt2'] ?? '')),
            'pMa_plvt3' => trim((string) ($q['ma_plvt3'] ?? '')),
            'pMa_hd' => trim((string) ($q['ma_hd'] ?? '')),
            'pMa_nhhd' => trim((string) ($q['ma_nhhd'] ?? '')),
            'pMa_kho' => trim((string) ($q['ma_kho'] ?? '')),
            'pMa_vt' => trim((string) ($q['ma_vt'] ?? '')),
            'pMa_nhvt' => trim((string) ($q['ma_nhvt'] ?? '')),
            'pHang_ban' => trim((string) ($q['hang_ban'] ?? '')),
            'pkhuyen_mai' => trim((string) ($q['khuyen_mai'] ?? '')),
            'pTra_ck' => trim((string) ($q['tra_ck'] ?? '')),
            'pTra_lai' => trim((string) ($q['tra_lai'] ?? '')),
            'pMa_NT' => trim((string) ($q['ma_nt'] ?? '')),
            'pMa_ct' => trim((string) ($q['ma_ct'] ?? '')),
            'pTrang_thai' => trim((string) ($q['trang_thai'] ?? '')),
            'pMa_lo' => trim((string) ($q['ma_lo'] ?? '')),
            'pMa_vitri' => trim((string) ($q['ma_vitri'] ?? '')),
            'pMa_httt' => trim((string) ($q['ma_httt'] ?? '')),
            'pMa_TT' => trim((string) ($q['ma_tt'] ?? '')),
            'pMa_bp' => trim((string) ($q['ma_bp'] ?? '')),
            'pMa_nvkd' => trim((string) ($q['ma_nvkd'] ?? '')),
            'pMa_spct' => trim((string) ($q['ma_spct'] ?? '')),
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
