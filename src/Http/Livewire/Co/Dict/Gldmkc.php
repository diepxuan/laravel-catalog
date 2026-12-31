<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Dict;

use Diepxuan\Catalog\Http\Livewire\Gl\Dict\Gldmkc as BaseGldmkc;

/**
 * Task 470 + 551 — CO: Danh mục bút toán kết chuyển tự động (GLDMKC),
 * menu `18.90.17` (sysMenu.par1 = **CO**).
 *
 * Alias của `Gl\Dict\Gldmkc` — cùng logic + view; khác module mặc định:
 *  - `02.90.05` GL → `pModuleid = 'GL'` (13 dòng cty 001)
 *  - `18.90.17` CO → `pModuleid = 'CO'` (0 dòng cty 001, 1 dòng cty 002)
 */
class Gldmkc extends BaseGldmkc
{
    public string $pModuleid = 'CO';
}
