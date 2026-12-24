<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Proc;

use Diepxuan\Catalog\Http\Livewire\So\Proc\Arcdkh as BaseArcdkh;

/**
 * Task 004 — PO: Số dư đầu kỳ công nợ phải trả (menu 10.10.44).
 *
 * Alias của So\Proc\Arcdkh — cùng bảng ArCdKh, SP asARGetCDKH.
 */
class Arcdkh extends BaseArcdkh
{
    protected function moduleTitle(): string
    {
        return 'Số dư đầu kỳ công nợ phải trả';
    }
}
