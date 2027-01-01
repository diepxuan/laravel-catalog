<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Po\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsPORptTH01;
use Illuminate\Support\Collection;

/**
 * Báo cáo `Porptth01` — READ-ONLY (task 068).
 * Web `Po\Rpt\Porptth01` (AbstractReport), SP `AsPORptTH01` (25 tham số).
 */
final class Porptth01Query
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

        return AsPORptTH01::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->dateVal($q, 'ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2' => $this->dateVal($q, 'ngay2', now()->toDateString()),
            'pMa_kh' => trim((string) ($q['ma_kh'] ?? '')),
            'pMa_nhkh' => trim((string) ($q['ma_nhkh'] ?? '')),
            'pMa_plkh1' => trim((string) ($q['ma_plkh1'] ?? '')),
            'pMa_plkh2' => trim((string) ($q['ma_plkh2'] ?? '')),
            'pMa_plkh3' => trim((string) ($q['ma_plkh3'] ?? '')),
            'pMa_hd' => trim((string) ($q['ma_hd'] ?? '')),
            'pMa_kho' => trim((string) ($q['ma_kho'] ?? '')),
            'pMa_vitri' => trim((string) ($q['ma_vitri'] ?? '')),
            'pMa_vt' => trim((string) ($q['ma_vt'] ?? '')),
            'pMa_nhvt' => trim((string) ($q['ma_nhvt'] ?? '')),
            'pMa_NT' => trim((string) ($q['ma_nt'] ?? '')),
            'pMa_ct' => trim((string) ($q['ma_ct'] ?? '')),
            'pTrang_thai' => trim((string) ($q['trang_thai'] ?? '')),
            'pMa_nhhd' => trim((string) ($q['ma_nhhd'] ?? '')),
            'pMa_plvt1' => trim((string) ($q['ma_plvt1'] ?? '')),
            'pMa_plvt2' => trim((string) ($q['ma_plvt2'] ?? '')),
            'pMa_plvt3' => trim((string) ($q['ma_plvt3'] ?? '')),
            'pMa_lo' => trim((string) ($q['ma_lo'] ?? '')),
            'pMa_Phi' => trim((string) ($q['ma_phi'] ?? '')),
            'pMa_httt' => trim((string) ($q['ma_httt'] ?? '')),
            'pMa_TT' => trim((string) ($q['ma_tt'] ?? '')),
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
