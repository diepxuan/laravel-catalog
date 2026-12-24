<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Balance;

use Diepxuan\Catalog\Http\Livewire\System\Balance\Transfer as BaseTransfer;

/**
 * Task 366 — Số dư ban đầu: Transfer (route `gl.balance.transfer`).
 *
 * Alias của `System\Balance\Transfer` — cùng logic + view.
 * Route cũ `/hethong/balance/*` (system.balance.*) vẫn giữ nguyên.
 */
class Transfer extends BaseTransfer
{
}
