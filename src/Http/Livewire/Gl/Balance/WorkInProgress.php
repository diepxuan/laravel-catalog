<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Balance;

use Diepxuan\Catalog\Http\Livewire\System\Balance\WorkInProgress as BaseWorkInProgress;

/**
 * Task 366 — Số dư ban đầu: WorkInProgress (route `gl.balance.work-in-progress`).
 *
 * Alias của `System\Balance\WorkInProgress` — cùng logic + view.
 * Route cũ `/hethong/balance/*` (system.balance.*) vẫn giữ nguyên.
 */
class WorkInProgress extends BaseWorkInProgress
{
}
