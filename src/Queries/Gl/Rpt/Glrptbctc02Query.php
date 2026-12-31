<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTC02;
use Illuminate\Support\Collection;

/**
 * Báo cáo BẢNG CÂN ĐỐI KẾ TOÁN `Glrptbctc02` — READ-ONLY (task 324).
 *
 * SP `asGLRptBCTC02` (6 tham số): `pma_cty, pQd_cdkt, pNgay, pChiTieuCoSoLieu, pMau, pDest`.
 * Lưu ý `pQd_cdkt` rỗng → 0 dòng; mặc định lấy `qd_cdkt` của công ty như web.
 */
final class Glrptbctc02Query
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

        $qdCdkt = trim((string) ($q['qd_cdkt'] ?? ''));

        return AsGLRptBCTC02::call([
            'pma_cty' => $companyCode,
            'pQd_cdkt' => $qdCdkt,
            'pNgay' => $this->dateVal($q, 'ngay', now()->toDateString()),
            'pChiTieuCoSoLieu' => (int) ($q['chi_tieu_co_so_lieu'] ?? 0) ? 1 : 0,
            'pMau' => trim((string) ($q['mau'] ?? '01')) ?: '01',
            'pDest' => trim((string) ($q['dest'] ?? '')),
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
