<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Ca\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsCARptTMNH06;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO SỔ CHI TIẾT TIỀN VAY `CARptTMNH06` — READ-ONLY.
 *
 * Web `Ca\Rpt\Carpttmnh06` (menu 04.20.??), SP `asCARptTMNH06` 6 tham số:
 * pMa_cty, pNgay_ct1, pNgay_ct2, pTk, pMa_Ku, pMa_Nt.
 *
 * Task 615: bộ lọc có radio VND/Ngoại tệ (`pLoaiNt`); VND khoá pMa_Nt='VND'.
 */
final class Carpttmnh06Query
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

        $loaiNt = (string) ($q['loai_nt'] ?? 'VND');
        $maNt = 'VND' === $loaiNt ? 'VND' : trim((string) ($q['ma_nt'] ?? ''));

        return AsCARptTMNH06::call([
            'pMa_cty'   => $companyCode,
            'pNgay_ct1' => (string) ($q['ngay_ct1'] ?? now()->startOfMonth()->toDateString()),
            'pNgay_ct2' => (string) ($q['ngay_ct2'] ?? now()->toDateString()),
            'pTk'       => trim((string) ($q['tk'] ?? '')),
            'pMa_Ku'    => trim((string) ($q['ma_ku'] ?? '')),
            'pMa_Nt'    => $maNt,
        ]);
    }

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        if (null === $first) {
            return [];
        }

        return array_keys(\is_array($first) ? $first : get_object_vars($first));
    }
}
