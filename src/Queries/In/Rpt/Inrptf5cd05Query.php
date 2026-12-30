<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptF5CD05_kho;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Inrptf5cd05` — READ-ONLY (task 500).
 *
 * Web `In\Rpt\Inrptf5cd05` (extends AbstractReport), SP `AsINRptF5CD05_kho`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Inrptf5cd05Query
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

        return AsINRptF5CD05_kho::call([
            'pMa_cty' => $companyCode,
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_vitri' => $this->val($q, 'ma_vitri'),
            'pTk_vt' => $this->val($q, 'tk_vt'),
            'pMa_nhvt' => $this->val($q, 'ma_nhvt'),
            'pNgay' => $this->val($q, 'ngay') !== '' ? $this->val($q, 'ngay') : now()->toDateString(),
            'pMa_nt' => $this->val($q, 'ma_nt'),
            'pdvt' => $this->val($q, 'dvt') !== '' ? $this->val($q, 'dvt') : '0',
            'pMa_lo' => $this->val($q, 'ma_lo'),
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
