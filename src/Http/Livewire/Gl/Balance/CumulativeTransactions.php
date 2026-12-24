<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Balance;

use Diepxuan\Catalog\Http\Livewire\System\Balance\CumulativeTransactions as BaseCumulativeTransactions;

/**
 * Task 366 — Số dư ban đầu: CumulativeTransactions (route `gl.balance.cumulative-transactions`).
 *
 * Alias của `System\Balance\CumulativeTransactions` — cùng logic + view.
 * Route cũ `/hethong/balance/*` (system.balance.*) vẫn giữ nguyên.
 */
class CumulativeTransactions extends BaseCumulativeTransactions
{
}
