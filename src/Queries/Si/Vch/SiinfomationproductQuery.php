<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Si\Vch;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Đọc **THÔNG TIN SẢN PHẨM & BẢN QUYỀN** `SiInfomationProduct` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Si\Vch\Siinfomationproduct` và API
 * `Api\V1\Si\Vch\SiinfomationproductController` đều đọc bảng `SiDmProduct`.
 *
 * ## Dữ liệu thật
 *
 * `SiDmProduct` **3 dòng** — `ProductID`, `ProductName`, `Description`.
 *
 * ## Form gốc chỉ hiển thị
 *
 * Tên sản phẩm, phiên bản, công ty, thông tin database, website/email.
 *
 * Nguồn dữ liệu: bảng `SiDmProduct`.
 */
final class SiinfomationproductQuery
{
    /**
     * Danh sách sản phẩm.
     *
     * @return Collection<int, object>
     */
    public function list(): Collection
    {
        return collect(
            DB::connection('sqlsrv')->table('SiDmProduct')
                ->orderBy('ProductID')
                ->get()
        );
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
