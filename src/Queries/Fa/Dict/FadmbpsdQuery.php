<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFAGetDMBPSD;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **BỘ PHẬN SỬ DỤNG** `FaDmBpsd` — **READ-ONLY**, menu `20.90.08`.
 *
 * TẦNG DÙNG CHUNG — web `Fa\Dict\Fadmbpsd` và API `Api\V1\Fa\Dict\FadmbpsdController`
 * đều gọi `asFAGetDMBPSD`.
 *
 * ## Dữ liệu thật
 *
 * `asFAGetDMBPSD` (pMa_cty, pMa_bpsd, pStruct='0') → **3 dòng (cty 002)**.
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Nguồn dữ liệu: `asFAGetDMBPSD`.
 */
final class FadmbpsdQuery
{
    use ResolvesCompany;

    /**
     * Danh sách bộ phận sử dụng.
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

        return AsFAGetDMBPSD::call([
            'pMa_cty'  => $companyCode,
            'pMa_bpsd' => trim((string) ($q['search'] ?? '')),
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
