<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Po\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsPORptF5TH02;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Porptf5th02` — READ-ONLY (task 495).
 *
 * Web `Po\Rpt\Porptf5th02` (extends AbstractReport), SP `AsPORptF5TH02`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Porptf5th02Query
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

        // Default doi xung web Porptf5th02: loai=THANG, so_ky=1,
        // thang/nam = thang/nam hien tai (int).
        $thang = (int) ($q['thang'] ?? now()->month);
        $nam   = (int) ($q['nam'] ?? now()->year);
        $soKy  = (int) ($q['so_ky'] ?? 1);

        return AsPORptF5TH02::call([
            'pma_cty' => $companyCode,
            'pLoai'   => $this->val($q, 'loai') !== '' ? $this->val($q, 'loai') : 'THANG',
            'pMa_ct'  => $this->val($q, 'ma_ct'),
            'pThang'  => $thang,
            'pNam'    => $nam,
            'pSo_ky'  => $soKy,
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
