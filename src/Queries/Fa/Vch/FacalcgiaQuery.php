<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGetCalcInfo;
use Illuminate\Support\Collection;

/**
 * Đọc **metadata tính toán / phân bổ** từ `sysCalcInfo` — **READ-ONLY**.
 *
 * 8 menu cùng bảng `sysCalcInfo`, mỗi menu 1 `MENU_ID` → 1 SP tính toán.
 * `asGetCalcInfo(pMenuID)` trả **1 dòng metadata** (menuid, spname, description).
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * Toàn bộ 8 SP (tính khấu hao / phân bổ) đều **INSERT/UPDATE** — màn hình chỉ
 * hiển thị metadata, chưa gắn nút gọi. API chỉ đọc metadata.
 *
 * Nguồn dữ liệu: `asGetCalcInfo` (pMenuID).
 */
class FacalcgiaQuery
{
    use ResolvesCompany;

    public const MENU_ID = '20.10.23';

    /**
     * Metadata của một menu tính toán.
     *
     * @param null|string $menuId menuid (mặc định 20.10.23)
     * @param null|string $maCty  (không dùng — SP không nhận ma_cty)
     *
     * @return Collection<int, object>
     */
    public function list(?string $menuId = null, ?string $maCty = null): Collection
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
