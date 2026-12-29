<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT04;
use Illuminate\Support\Collection;

/**
 * Đọc TỜ KHAI THUẾ TNDN TẠM TÍNH `GLRptBCT04` — READ-ONLY.
 *
 * Web `Gl\Rpt\Glrptbct04`, SP `asGLRptBCT04` 4 tham số:
 * pMa_Cty, pNgay1, pNgay2, pMau.
 *
 * Task 319: rà soát ảnh SimbaERP.
 */
final class Glrptbct04Query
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

        return AsGLRptBCT04::call([
            'pMa_Cty' => $companyCode,
            'pNgay1'  => $this->val($q, 'ngay1'),
            'pNgay2'  => $this->val($q, 'ngay2'),
            'pMau'    => $this->val($q, 'mau') !== '' ? $this->val($q, 'mau') : '01',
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
