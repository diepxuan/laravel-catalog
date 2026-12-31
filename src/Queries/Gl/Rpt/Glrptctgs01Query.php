<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptCTGS01;
use Illuminate\Support\Collection;

/**
 * Sổ đăng ký chứng từ ghi sổ GLRptCTGS01 — READ-ONLY (task 303).
 * SP `asGLRptCTGS01` (3 tham số).
 */
final class Glrptctgs01Query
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

        return AsGLRptCTGS01::call([
            'pMa_cty' => $companyCode,
            'pNgay_ct1' => $this->dateVal($q, 'ngay_ct1', now()->startOfMonth()->toDateString()),
            'pNgay_ct2' => $this->dateVal($q, 'ngay_ct2', now()->toDateString()),
        ]);
    }

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        return null === $first ? [] : array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    private function dateVal(array $q, string $key, string $default): string
    {
        $v = trim((string) ($q[$key] ?? ''));

        return '' === $v ? $default : $v;
    }
}
