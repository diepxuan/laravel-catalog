<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSORptF5BCPT04;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Sorptf5bcpt04` — READ-ONLY (task 057).
 *
 * Web `So\Rpt\Sorptf5bcpt04` (extends AbstractReport), SP `AsSORptF5BCPT04`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Sorptf5bcpt04Query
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

        return AsSORptF5BCPT04::call([
            'pMa_cty' => $companyCode,
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pMa_nhkh' => $this->val($q, 'ma_nhkh'),
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pMa_nhvt' => $this->val($q, 'ma_nhvt'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_Bp' => $this->val($q, 'ma_bp'),
            'pMa_Nvkd' => $this->val($q, 'ma_nvkd'),
            'pMa_Hd' => $this->val($q, 'ma_hd'),
            'pkhuyen_mai' => $this->val($q, 'khuyen_mai'),
            'pTra_ck' => $this->val($q, 'tra_ck'),
            'pHang_ban' => $this->val($q, 'hang_ban'),
            'pTra_lai' => $this->val($q, 'tra_lai'),
            'pNgay1' => $this->val($q, 'ngay1') !== '' ? $this->val($q, 'ngay1') : now()->startOfMonth()->toDateString(),
            'pNgay2' => $this->val($q, 'ngay2') !== '' ? $this->val($q, 'ngay2') : now()->toDateString(),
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
