<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Dict;

/**
 * Task 469 — CO: Danh mục sản phẩm (CODMSPCT), menu 18.90.02.
 *
 * Route: `co.dict.codmspct189002`.
 *
 * Lọc `san_pham = 1` → **19 dòng (cty 001)**, 5 dòng (cty 002).
 */
class Codmspct189002 extends Codmspct
{
    public const SAN_PHAM = '1';

    public string $pIsSP = self::SAN_PHAM;
}
