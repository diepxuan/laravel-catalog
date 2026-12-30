<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsF5ARRptBCCN02;
use Illuminate\Support\Collection;

/**
 * Đọc F5 BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ `F5ARRptBCCN02` — READ-ONLY.
 *
 * Web `Gl\Rpt\Glrptf5bccn02`, SP `asF5ARRptBCCN02` dùng key KHÔNG có tiền
 * tố `p`: ma_cty, Tk, Ngay1, Ngay2. Task 488: port F5.
 */
final class Glrptf5bccn02Query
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

        return AsF5ARRptBCCN02::call([
            'ma_cty' => $companyCode,
            'Tk'     => trim((string) ($q['tk'] ?? '')),
            'Ngay1'  => trim((string) ($q['ngay1'] ?? '')) !== '' ? trim((string) $q['ngay1']) : now()->startOfMonth()->toDateString(),
            'Ngay2'  => trim((string) ($q['ngay2'] ?? '')) !== '' ? trim((string) $q['ngay2']) : now()->toDateString(),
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
