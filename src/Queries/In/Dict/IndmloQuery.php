<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINGetDMLO;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **LÔ HÀNG** `InDmLo` — **READ-ONLY**, menu `14.90.20`.
 *
 * TẦNG DÙNG CHUNG — web `In\Dict\Indmlo` và API `Api\V1\In\Dict\IndmloController`
 * đều gọi `asINGetDMLO`.
 *
 * ## Dữ liệu thật
 *
 * `asINGetDMLO` (pMa_cty, pMa_lo, pStruct='0') → **4 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Nguồn dữ liệu: `asINGetDMLO`.
 */
final class IndmloQuery
{
    use ResolvesCompany;

    /**
     * Danh sách lô hàng.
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

        return AsINGetDMLO::call([
            'pMa_cty'  => $companyCode,
            'pMa_lo'   => trim((string) ($q['search'] ?? '')),
            'pStruct'  => '0',
        ]);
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
