<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSORptF5BCPT03;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Sorptf5bcpt03` — READ-ONLY (task 496).
 *
 * Web `So\Rpt\Sorptf5bcpt03` (extends AbstractReport), SP `AsSORptF5BCPT03`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Sorptf5bcpt03Query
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

        return AsSORptF5BCPT03::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1') !== '' ? $this->val($q, 'ngay1') : now()->startOfMonth()->toDateString(),
            'pNgay2' => $this->val($q, 'ngay2') !== '' ? $this->val($q, 'ngay2') : now()->toDateString(),
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pMa_nhkh' => $this->val($q, 'ma_nhkh'),
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pMa_nhvt' => $this->val($q, 'ma_nhvt'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_bp' => $this->val($q, 'ma_bp'),
            'pMa_nvkd' => $this->val($q, 'ma_nvkd'),
            'pMa_hd' => $this->val($q, 'ma_hd'),
            'pMa_nhhd' => $this->val($q, 'ma_nhhd'),
            'pMa_plkh1' => $this->val($q, 'ma_plkh1'),
            'pMa_plkh2' => $this->val($q, 'ma_plkh2'),
            'pMa_plkh3' => $this->val($q, 'ma_plkh3'),
            'pMa_plvt1' => $this->val($q, 'ma_plvt1'),
            'pMa_plvt2' => $this->val($q, 'ma_plvt2'),
            'pMa_plvt3' => $this->val($q, 'ma_plvt3'),
            'pkhuyen_mai' => $this->val($q, 'khuyen_mai'),
            'pTra_ck' => $this->val($q, 'tra_ck'),
            'pHang_ban' => $this->val($q, 'hang_ban'),
            'pTra_lai' => $this->val($q, 'tra_lai'),
            'pMa_nt' => $this->val($q, 'ma_nt'),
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

    private function val(array $q, string $key): string
    {
        if (!isset($q[$key])) {
            return '';
        }

        return trim((string) $q[$key]);
    }
}
