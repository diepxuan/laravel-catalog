<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Diepxuan\Catalog\Http\Livewire\Po\Vch\Povchpo3 as BasePovchpo3;

/**
 * Task 484 — PO: Hoá đơn mua hàng nhập khẩu (PO7), menu 10.10.17.
 *
 * Route: `po.vch.povchpo7`. Cùng bảng `POPH3`/`POCT3` với PO3 — alias
 * `extends Povchpo3` với `MA_CT='PO7'`.
 *
 * SP `asPOFilt3` @pKeyPh='ma_cty=... and ma_ct=PO7' → **2 dòng (cty 001)**.
 */
class Povchpo7 extends BasePovchpo3
{
    public const MA_CT = 'PO7';
}
