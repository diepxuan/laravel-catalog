<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Balance;

use Diepxuan\Catalog\Http\Livewire\System\Balance\InventoryOpening as BaseInventoryOpening;

/**
 * Task 366 — Số dư ban đầu: InventoryOpening (route `gl.balance.inventory-opening`).
 *
 * Alias của `System\Balance\InventoryOpening` — cùng logic + view.
 * Route cũ `/hethong/balance/*` (system.balance.*) vẫn giữ nguyên.
 */
class InventoryOpening extends BaseInventoryOpening
{
}
