<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Balance;

use Diepxuan\Catalog\Http\Livewire\System\Balance\AccountsReceivable as BaseAccountsReceivable;

/**
 * Task 366 — Số dư ban đầu: AccountsReceivable (route `gl.balance.accounts-receivable`).
 *
 * Alias của `System\Balance\AccountsReceivable` — cùng logic + view.
 * Route cũ `/hethong/balance/*` (system.balance.*) vẫn giữ nguyên.
 */
class AccountsReceivable extends BaseAccountsReceivable
{
}
