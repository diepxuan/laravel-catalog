<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFAGetDMNHTS;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **NHÓM TÀI SẢN** `FaDmNhts` — **READ-ONLY**, menu `20.90.11`.
 *
 * TẦNG DÙNG CHUNG — web `Fa\Dict\Fadmnhts` và API `Api\V1\Fa\Dict\FadmnhtsController`
 * đều gọi `asFAGetDMNHTS`.
 *
 * ## Dữ liệu thật
 *
 * `asFAGetDMNHTS` (pMa_cty, pMa_nhts, pStruct='0', pLoai_nh) →
 * **7 dòng (cty 002)** / 0 dòng (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`) + lọc `pLoai_nh`.
 *
 * Nguồn dữ liệu: `asFAGetDMNHTS`.
 */
final class FadmnhtsQuery
{
    use ResolvesCompany;

    /**
     * Danh sách nhóm tài sản.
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

        return AsFAGetDMNHTS::call([
            'pMa_cty'  => $companyCode,
            'pMa_nhts' => trim((string) ($q['search'] ?? '')),
            'pStruct'  => '0',
            'pLoai_nh' => trim((string) ($q['loai_nh'] ?? '')),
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
