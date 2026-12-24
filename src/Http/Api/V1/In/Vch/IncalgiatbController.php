<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Vch;

use Diepxuan\Catalog\Http\Api\V1\In\Vch\IncalcgiasController as BaseController;

/**
 * API **TÍNH GIÁ** `Incalgiatb` — menu `14.10.26`.
 *
 * Task 480: alias mỏng — dùng chung `sysCalcInfo`, chỉ khác `MENU_ID`.
 *
 * **READ-ONLY** — SP GHI (INSERT/UPDATE) chưa gắn nút trên web.
 */
final class IncalgiatbController extends BaseController
{
    protected function menuId(): string
    {
        return '14.10.26';
    }
}
