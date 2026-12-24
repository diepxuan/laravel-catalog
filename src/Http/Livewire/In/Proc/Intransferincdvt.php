<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Proc;

use Diepxuan\Catalog\Http\Livewire\System\Balance\InventoryTransfer as BaseInventoryTransfer;

/**
 * Task 476 — IN: Chuyển tồn kho sang năm sau (INTransferINCDVT), menu 14.10.38.
 *
 * Route: `in.proc.intransferincdvt`.
 *
 * Alias của `System\Balance\InventoryTransfer` — component đã có sẵn
 * ("Chuyển Tồn Kho Sang Năm Sau", view `system/balance/inventory-transfer`).
 *
 * Dữ liệu liên quan: `InCdVt` (89.897 dòng — năm 2027: 3.053, 2026: 15.155,
 * 2025: 14.364, ...), `InCdFifo` rỗng.
 */
class Intransferincdvt extends BaseInventoryTransfer
{
}
