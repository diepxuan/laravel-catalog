<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSOGetDMTS;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **THUẾ SUẤT** `SoDmTs` — **READ-ONLY**, menu `06.90.50`.
 *
 * TẦNG DÙNG CHUNG — web `So\Dict\Sodmts` và API `Api\V1\So\Dict\SodmtsController`
 * đều gọi `asSOGetDMTS`.
 *
 * ## Dữ liệu thật
 *
 * `asSOGetDMTS` (pMa_cty, pMa_thue, pStruct='0') → **5 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 * SP ghi `asSOInsDMTS` / `asSOUpdDMTS` / `asSODelDMTS` có tồn tại nhưng chưa audit.
 *
 * Nguồn dữ liệu: `asSOGetDMTS`.
 */
final class SodmtsQuery
{
    use ResolvesCompany;

    /**
     * Danh sách thuế suất.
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

        return AsSOGetDMTS::call([
            'pMa_cty'  => $companyCode,
            'pMa_thue' => trim((string) ($q['search'] ?? '')),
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
