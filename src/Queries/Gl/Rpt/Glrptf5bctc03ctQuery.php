<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptF5BCTC03CT;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Glrptf5bctc03ct` — READ-ONLY (task 310).
 *
 * Web `Gl\Rpt\Glrptf5bctc03ct` (extends AbstractReport), SP `AsGLRptF5BCTC03CT`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Glrptf5bctc03ctQuery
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

        return AsGLRptF5BCTC03CT::call([
            'pMa_cty' => $companyCode,
            'pTk' => $this->val($q, 'tk'),
            'pTk_du' => $this->val($q, 'tk_du'),
            'pNo_co' => $this->val($q, 'no_co'),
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
