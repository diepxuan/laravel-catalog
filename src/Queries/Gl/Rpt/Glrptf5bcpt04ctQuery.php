<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptF5BCPT04CT;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Glrptf5bcpt04ct` — READ-ONLY (task 490).
 *
 * Web `Gl\Rpt\Glrptf5bcpt04ct` (extends AbstractReport), SP `AsGLRptF5BCPT04CT`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Glrptf5bcpt04ctQuery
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

        // Default doi xung web Glrptf5bcpt04ct: nam=nam hien tai, thang1=1,
        // thang2=thang hien tai, no_co='0'.
        return AsGLRptF5BCPT04CT::call([
            'pMa_cty' => $companyCode,
            'pNam'    => (int) ($q['nam'] ?? now()->year),
            'pThang1' => (int) ($q['thang1'] ?? 1),
            'pThang2' => (int) ($q['thang2'] ?? now()->month),
            'pTk'     => $this->val($q, 'tk'),
            'pTk_du'  => $this->val($q, 'tk_du'),
            'pNo_co'  => $this->val($q, 'no_co') !== '' ? $this->val($q, 'no_co') : '0',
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
