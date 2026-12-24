<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSOGetDMNVKD;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **NHÂN VIÊN KINH DOANH** `SoDmNvkd` — **READ-ONLY**, menu `06.90.38`.
 *
 * TẦNG DÙNG CHUNG — web `So\Dict\Sodmnvkd` và API
 * `Api\V1\So\Dict\SodmnvkdController` đều gọi `asSOGetDMNVKD`.
 *
 * ## Dữ liệu thật
 *
 * `asSOGetDMNVKD` (pMa_cty, pMa_nvkd, pStruct='0') → **11 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 * (SP ghi `asSOInsDMNVKD` / `asSOUpdDMNVKD` / `asSODelDMNVKD` có tồn tại nhưng
 * chưa audit payload — mở ở task riêng.)
 *
 * Nguồn dữ liệu: `asSOGetDMNVKD`.
 */
final class SodmnvkdQuery
{
    use ResolvesCompany;

    /**
     * Danh sách nhân viên kinh doanh.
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

        return AsSOGetDMNVKD::call([
            'pMa_cty'  => $companyCode,
            'pMa_nvkd' => trim((string) ($q['search'] ?? '')),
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
