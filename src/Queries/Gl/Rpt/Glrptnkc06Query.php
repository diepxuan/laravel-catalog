<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC06;
use Illuminate\Support\Collection;

/**
 * Đọc báo cáo `Glrptnkc06` — READ-ONLY (task 336).
 *
 * Web `Gl\Rpt\Glrptnkc06` (extends AbstractReport), SP `AsGLRptNKC06`.
 * Các tham số text mặc định '' (task 616: SP lọc `(@p='' OR col=@p)`).
 */
final class Glrptnkc06Query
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

        return AsGLRptNKC06::call([
            'pMa_cty' => $companyCode,
            'pNgay_ct1' => $this->dateVal($q, 'ngay_ct1', now()->startOfMonth()->toDateString()),
            'pNgay_ct2' => $this->dateVal($q, 'ngay_ct2', now()->toDateString()),
            'pTk' => $this->val($q, 'tk'),
            'pMa_Nt' => $this->val($q, 'ma_nt'),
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

    private function dateVal(array $q, string $key, string $default): string
    {
        $v = trim((string) ($q[$key] ?? ''));

        return '' === $v ? $default : $v;
    }
}
