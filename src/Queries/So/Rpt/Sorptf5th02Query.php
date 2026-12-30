<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSORptF5TH02;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Sorptf5th02` — READ-ONLY (task 494).
 *
 * Web `So\Rpt\Sorptf5th02` (extends AbstractReport), SP `AsSORptF5TH02`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Sorptf5th02Query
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

        $thang = (int) ($q['thang'] ?? now()->month);
        $nam   = (int) ($q['nam'] ?? now()->year);
        $soKy  = (int) ($q['so_ky'] ?? 1);

        return AsSORptF5TH02::call([
            'pma_cty' => $companyCode,
            'pThang'  => $thang,
            'pNam'    => $nam,
            'pSo_ky'  => $soKy,
            'pLoai'   => $this->val($q, 'loai') !== '' ? $this->val($q, 'loai') : 'THANG',
            'pLoai_CT' => $this->val($q, 'loai_ct'),
            'pMa_nt'  => $this->val($q, 'ma_nt'),
            'pMa_vt'  => $this->val($q, 'ma_vt'),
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
