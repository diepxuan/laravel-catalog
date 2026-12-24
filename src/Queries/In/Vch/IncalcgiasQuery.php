<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Vch;

use Diepxuan\Simba\StoredProcedures\AsGetCalcInfo;
use Illuminate\Support\Collection;

/**
 * Đọc **metadata tính giá** từ `sysCalcInfo` — **READ-ONLY**.
 *
 * 3 menu IN cùng bảng `sysCalcInfo`, mỗi menu 1 `MENU_ID` → 1 SP tính giá.
 * `asGetCalcInfo(pMenuID)` trả **1 dòng metadata** (menuid, spname, description).
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * `asINCalGiaTB` / `asINCalGiabqdd` / `asInCalGiaFIFO` đều **INSERT/UPDATE** —
 * màn hình chỉ hiển thị metadata, chưa gắn nút gọi. API chỉ đọc metadata.
 *
 * Nguồn dữ liệu: `asGetCalcInfo` (pMenuID).
 */
final class IncalcgiasQuery
{
    public const MENU_ID = '14.10.26';

    /**
     * Metadata của một menu tính giá.
     *
     * @param null|string $menuId menuid (mặc định 14.10.26)
     *
     * @return Collection<int, object>
     */
    public function list(?string $menuId = null): Collection
    {
        return AsGetCalcInfo::call([
            'pMenuID' => trim((string) ($menuId ?? self::MENU_ID)),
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
