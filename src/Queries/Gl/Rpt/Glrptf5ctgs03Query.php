<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptF5CTGS03;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Glrptf5ctgs03` — READ-ONLY (task 141).
 *
 * Web `Gl\Rpt\Glrptf5ctgs03` (extends AbstractReport), SP `AsGLRptF5CTGS03`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Glrptf5ctgs03Query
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

        return AsGLRptF5CTGS03::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1') !== '' ? $this->val($q, 'ngay1') : now()->startOfMonth()->toDateString(),
            'pNgay2' => $this->val($q, 'ngay2') !== '' ? $this->val($q, 'ngay2') : now()->toDateString(),
            'pNgay_lo' => $this->val($q, 'ngay_lo'),
            'pSo_lo' => $this->val($q, 'so_lo'),
            'pTk' => $this->val($q, 'tk'),
            'pTk_du' => $this->val($q, 'tk_du'),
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
