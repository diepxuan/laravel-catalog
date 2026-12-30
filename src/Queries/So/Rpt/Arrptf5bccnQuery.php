<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsARRptF5BCCN;
use Illuminate\Support\Collection;

/**
 * Đọc F5 BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ `ARRptF5BCCN` — READ-ONLY.
 *
 * Web `So\Rpt\Arrptf5bccn`, SP `asARRptF5BCCN` 6 tham số với key KHÔNG có
 * tiền tố `p`: ma_cty, Tk, ma_kh, Ngay1, Ngay2, ma_nt.
 *
 * Task 498: port F5.
 */
final class Arrptf5bccnQuery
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

        return AsARRptF5BCCN::call([
            'ma_cty' => $companyCode,
            'Tk'     => trim((string) ($q['tk'] ?? '')),
            'ma_kh'  => trim((string) ($q['ma_kh'] ?? '')),
            'Ngay1'  => trim((string) ($q['ngay1'] ?? '')) !== '' ? trim((string) $q['ngay1']) : now()->startOfMonth()->toDateString(),
            'Ngay2'  => trim((string) ($q['ngay2'] ?? '')) !== '' ? trim((string) $q['ngay2']) : now()->toDateString(),
            'ma_nt'  => trim((string) ($q['ma_nt'] ?? '')),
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
}
