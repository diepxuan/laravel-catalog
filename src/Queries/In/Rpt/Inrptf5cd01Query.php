<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptF5CD01;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Inrptf5cd01` — READ-ONLY (task 501).
 *
 * Web `In\Rpt\Inrptf5cd01` (extends AbstractReport), SP `AsINRptF5CD01`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Inrptf5cd01Query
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

        return AsINRptF5CD01::call([
            'pMa_cty' => $companyCode,
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_vitri' => $this->val($q, 'ma_vitri'),
            'pMa_lo' => $this->val($q, 'ma_lo'),
            'pTk_vt' => $this->val($q, 'tk_vt'),
            'pNgay1' => $this->val($q, 'ngay1') !== '' ? $this->val($q, 'ngay1') : now()->startOfMonth()->toDateString(),
            'pNgay2' => $this->val($q, 'ngay2') !== '' ? $this->val($q, 'ngay2') : now()->toDateString(),
            'pNxt' => $this->val($q, 'nxt') !== '' ? $this->val($q, 'nxt') : '1',
            'pPSDC' => $this->val($q, 'psdc'),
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
