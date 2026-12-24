<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Co\Vch;

use Diepxuan\Catalog\Http\Api\V1\Co\Vch\CocalcgiaController as BaseController;

/**
 * API **TÍNH TOÁN & PHÂN BỔ** `Codelpostcp2gl171511` — menu `17.15.11`.
 *
 * Task 481: alias mỏng — dùng chung `sysCalcInfo`, chỉ khác `MENU_ID`.
 * Kế thừa `Co\Vch\Cocalcgia` và override `menuId()` → `17.15.11`.
 *
 * **READ-ONLY** — SP GHI (INSERT/UPDATE) chưa gắn nút trên web.
 */
final class Codelpostcp2gl171511Controller extends BaseController
{
    /**
     * MENU_ID của menu này — validate mã hợp lệ.
     */
    protected function menuId(): string
    {
        return '17.15.11';
    }
}
