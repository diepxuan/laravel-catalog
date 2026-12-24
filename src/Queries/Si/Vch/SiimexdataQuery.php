<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Si\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSiGetImExDataInfo;
use Illuminate\Support\Collection;

/**
 * Đọc **CHUYỂN SỐ LIỆU IMPORT/EXPORT** `SiImExData` — **READ-ONLY**, menu `90.30.05`.
 *
 * TẦNG DÙNG CHUNG — web `Si\Vch\Siimexdata` và API `Api\V1\Si\Vch\SiimexdataController`
 * đều gọi `asSiGetImExDataInfo`.
 *
 * ## Dữ liệu thật
 *
 * `asSiGetImExDataInfo` (pMa_Cty, pCodeName) → **25 dòng** (cty 001).
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * `asSiInsertImExData` (pXmlData, pTable_name, pWs_id, pNgay1, pNgay2, pProc,
 * pMa_cty, pDel, pMa_ct) — import thật, KHÔNG gọi từ màn hình này.
 *
 * ## Chỉ đọc
 *
 * Web chỉ có bảng + 2 ô lọc (`pCodeName`, `search` client), không nút thêm/sửa/xoá.
 *
 * Nguồn dữ liệu: `asSiGetImExDataInfo`.
 */
final class SiimexdataQuery
{
    use ResolvesCompany;

    /**
     * Danh sách cấu hình chuyển số liệu.
     *
     * @param array<string, mixed> $q     Bộ lọc từ request
     * @param null|string          $maCty
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $rows = AsSiGetImExDataInfo::call([
            'pMa_Cty'   => $companyCode,
            'pCodeName' => trim((string) ($q['code_name'] ?? '')),
        ]);

        if (isset($q['search']) && '' !== trim((string) $q['search'])) {
            $s = mb_strtolower(trim((string) $q['search']));
            $rows = $rows->filter(static fn ($it): bool => str_contains(mb_strtolower((string) ($it->code_name ?? '')), $s)
                || str_contains(mb_strtolower((string) ($it->description ?? '')), $s))->values();
        }

        return $rows;
    }

    /**
     * Tên cột của dòng đầu.
     *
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
