<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Balance;

use Diepxuan\Catalog\Http\Livewire\System\Balance\InventoryTransfer as BaseInventoryTransfer;

/**
 * Task 366 — Số dư ban đầu: InventoryTransfer (route `gl.balance.inventory-transfer`).
 *
 * Alias của `System\Balance\InventoryTransfer` — cùng logic + view.
 * Route cũ `/hethong/balance/*` (system.balance.*) vẫn giữ nguyên.
 */
class InventoryTransfer extends BaseInventoryTransfer
{
}
