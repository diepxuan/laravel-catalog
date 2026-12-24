<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Vch;

use Diepxuan\Catalog\Http\Api\V1\Fa\Vch\FacalcgiaController as BaseController;

/**
 * API **TÍNH TOÁN & PHÂN BỔ** `Facalkhts` — menu `20.10.23`.
 *
 * Task 481: alias mỏng — dùng chung `sysCalcInfo`, chỉ khác `MENU_ID`.
 * Kế thừa `Fa\Vch\Facalcgia` và override `menuId()` → `20.10.23`.
 *
 * **READ-ONLY** — SP GHI (INSERT/UPDATE) chưa gắn nút trên web.
 */
final class FacalkhtsController extends BaseController
{
    /**
     * MENU_ID của menu này — validate mã hợp lệ.
     */
    protected function menuId(): string
    {
        return '20.10.23';
    }
}
