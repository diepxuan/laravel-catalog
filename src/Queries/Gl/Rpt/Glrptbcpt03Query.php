<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCPT03;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Glrptbcpt03` — READ-ONLY (task 289).
 *
 * Web `Gl\Rpt\Glrptbcpt03` (extends AbstractReport), SP `AsGLRptBCPT03`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Glrptbcpt03Query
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

        return AsGLRptBCPT03::call([
            'pMa_cty' => $companyCode,
            'pMa_Cty' => $this->val($q, 'ma__cty'),
            'pLoai' => $this->val($q, 'loai'),
            'pThang' => $this->val($q, 'thang'),
            'pNam' => $this->val($q, 'nam'),
            'pSo_ky' => $this->val($q, 'so_ky'),
            'pMau' => $this->val($q, 'mau'),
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
