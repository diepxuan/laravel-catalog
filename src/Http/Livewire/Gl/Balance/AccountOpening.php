<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Balance;

use Diepxuan\Catalog\Http\Livewire\System\Balance\AccountOpening as BaseAccountOpening;

/**
 * Task 366 — Số dư ban đầu: AccountOpening (route `gl.balance.account-opening`).
 *
 * Alias của `System\Balance\AccountOpening` — cùng logic + view.
 * Route cũ `/hethong/balance/*` (system.balance.*) vẫn giữ nguyên.
 */
class AccountOpening extends BaseAccountOpening
{
}
