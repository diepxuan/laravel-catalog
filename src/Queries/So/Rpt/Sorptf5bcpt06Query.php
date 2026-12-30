<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSORptF5BCPT06;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Sorptf5bcpt06` — READ-ONLY (task 202).
 *
 * Web `So\Rpt\Sorptf5bcpt06` (extends AbstractReport), SP `AsSORptF5BCPT06`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Sorptf5bcpt06Query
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

        return AsSORptF5BCPT06::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1') !== '' ? $this->val($q, 'ngay1') : now()->startOfMonth()->toDateString(),
            'pNgay2' => $this->val($q, 'ngay2') !== '' ? $this->val($q, 'ngay2') : now()->toDateString(),
            'pMa_ct' => $this->val($q, 'ma_ct'),
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pMa_nhkh' => $this->val($q, 'ma_nhkh'),
            'pMa_plkh1' => $this->val($q, 'ma_plkh1'),
            'pMa_plkh2' => $this->val($q, 'ma_plkh2'),
            'pMa_plkh3' => $this->val($q, 'ma_plkh3'),
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pMa_nhvt' => $this->val($q, 'ma_nhvt'),
            'pTk_vt' => $this->val($q, 'tk_vt'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_Bp' => $this->val($q, 'ma_bp'),
            'pMa_Nvkd' => $this->val($q, 'ma_nvkd'),
            'pMa_Hd' => $this->val($q, 'ma_hd'),
            'pMa_Httt' => $this->val($q, 'ma_httt'),
            'pkhuyen_mai' => $this->val($q, 'khuyen_mai') !== '' ? $this->val($q, 'khuyen_mai') : '1',
            'pTra_ck' => $this->val($q, 'tra_ck') !== '' ? $this->val($q, 'tra_ck') : '1',
            'pHang_ban' => $this->val($q, 'hang_ban') !== '' ? $this->val($q, 'hang_ban') : '1',
            'pTra_lai' => $this->val($q, 'tra_lai') !== '' ? $this->val($q, 'tra_lai') : '0',
            'pMa_nt' => $this->val($q, 'ma_nt'),
            'pDvt' => $this->val($q, 'dvt'),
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
