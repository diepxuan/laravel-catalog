<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Vch;

use Diepxuan\Catalog\Http\Livewire\Gl\Vch\Glpost2glkc as BaseGlpost2glkc;

/**
 * Task 483 — CO: Kết chuyển chi phí tự động (GLPost2GLKC), menu 18.10.02.
 *
 * Route: `co.vch.glpost2glkc`. `sysMenu.par1='CO'` → `pModuleid='CO'`.
 * Alias của `Gl\Vch\Glpost2glkc`.
 */
class Glpost2glkc extends BaseGlpost2glkc
{
    public const MODULE_ID = 'CO';
}
