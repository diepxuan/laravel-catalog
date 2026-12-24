<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Balance;

use Diepxuan\Catalog\Http\Livewire\System\Balance\AccountsPayable as BaseAccountsPayable;

/**
 * Task 366 — Số dư ban đầu: AccountsPayable (route `gl.balance.accounts-payable`).
 *
 * Alias của `System\Balance\AccountsPayable` — cùng logic + view.
 * Route cũ `/hethong/balance/*` (system.balance.*) vẫn giữ nguyên.
 */
class AccountsPayable extends BaseAccountsPayable
{
}
