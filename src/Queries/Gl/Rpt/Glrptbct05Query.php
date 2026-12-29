<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT05;
use Illuminate\Support\Collection;

/**
 * Đọc TỜ KHAI QUYẾT TOÁN THUẾ TNDN `GLRptBCT05` — READ-ONLY.
 *
 * Web `Gl\Rpt\Glrptbct05`, SP `asGLRptBCT05` 4 tham số:
 * pMa_Cty, pNgay1, pNgay2, pMau (int, web default 0).
 *
 * Task 320: rà soát ảnh SimbaERP.
 */
final class Glrptbct05Query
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

        // pMau la int (web public int $pMau = 0).
        $mau = isset($q['mau']) && is_numeric($q['mau']) ? (int) $q['mau'] : 0;

        return AsGLRptBCT05::call([
            'pMa_Cty' => $companyCode,
            'pNgay1'  => $this->val($q, 'ngay1'),
            'pNgay2'  => $this->val($q, 'ngay2'),
            'pMau'    => $mau,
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
