<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Dict;

use Diepxuan\Catalog\Http\Livewire\So\Dict\Sidmnhhd as BaseSidmnhhd;

/**
 * Task 084 + 540 — Nhóm hợp đồng (module Po), dùng chung bảng SiDmNhHd.
 * Kế thừa toàn bộ CRUD từ So\Dict\Sidmnhhd.
 */
class Sidmnhhd extends BaseSidmnhhd
{
    protected function moduleTitle(): string
    {
        return 'Nhóm hợp đồng - Mua hàng';
    }
}
