<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMHTTT;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **HÌNH THỨC THANH TOÁN** `SiDmHttt` — **READ-ONLY**, menu `06.90.05`.
 *
 * TẦNG DÙNG CHUNG — web `So\Dict\Sodmhttt` (+ alias `Po\Dict\Podmhttt`) và API
 * `Api\V1\So\Dict\SodmhtttController` (+ alias PO) đều gọi `asSIGetDMHTTT`.
 *
 * ## Dùng chung bảng — phân biệt `pModuleid`
 *
 * | Module | Menu | `pModuleid` | Số dòng |
 * |---|---|---|---:|
 * | SO | `06.90.05` | `'SO'` | **7** |
 * | PO | `10.90.02` | `'PO'` | **6** |
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 * SP ghi `asSIInsDMHTTT` / `asSIUpdDMHTTT` / `asSIDelDMHTTT` có tồn tại nhưng
 * chưa audit payload.
 *
 * Nguồn dữ liệu: `asSIGetDMHTTT` (pMa_cty, pMa_httt, pModuleid, pStruct='0').
 */
final class SodmhtttQuery
{
    use ResolvesCompany;

    /**
     * Danh sách hình thức thanh toán.
     *
     * @param array<string, mixed> $q        Bộ lọc từ request
     * @param null|string          $maCty
     * @param null|string          $moduleId `'SO'` | `'PO'` | `'IN'`
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null, ?string $moduleId = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMHTTT::call([
            'pMa_cty'   => $companyCode,
            'pMa_httt'  => trim((string) ($q['search'] ?? '')),
            'pModuleid' => trim((string) ($moduleId ?? 'SO')),
            'pStruct'   => '0',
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
