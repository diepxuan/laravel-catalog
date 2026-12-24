<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Si\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Đọc **NGÀY ĐẦU NĂM TÀI CHÍNH** `SMFFY` — **READ-ONLY**, menu `90.30.26`.
 *
 * TẦNG DÙNG CHUNG — web `Si\Vch\Smffy` và API
 * `Api\V1\Si\Vch\SmffyController` đều đọc bảng `SiSetup`.
 *
 * ## Dữ liệu thật
 *
 * Bảng `SiSetup` (mỗi cty 1 dòng):
 *
 * | cty | `ngay_dntc` | `ngay_ks` |
 * |---|---|---|
 * | 001 | `1900-01-01` | `2026-10-30` |
 * | 002 | `1900-01-01` | `2022-04-30` |
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * `asSiUpd_Ngay_dntc` (pMa_cty, pNgay_dntc) — cập nhật ngày đầu năm tài chính.
 * Màn hình hiển thị cấu hình hiện tại, **chưa gắn nút cập nhật**.
 *
 * Nguồn dữ liệu: bảng `SiSetup`.
 */
final class SmffyQuery
{
    use ResolvesCompany;

    /**
     * Cấu hình ngày đầu năm tài chính.
     *
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $row = DB::connection('sqlsrv')->table('SiSetup')
            ->where('ma_cty', $companyCode)
            ->first();

        return null === $row ? collect() : collect([(object) $row]);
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
