<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Dict;

/**
 * Task 469 — CO: Danh mục công trình (CODMSPCT), menu 18.90.05.
 *
 * Route: `co.dict.codmspct189005`.
 *
 * Cùng bảng CODMSPCT với menu 18.90.02 (Sản phẩm) nhưng khác `san_pham`:
 * menu 18.90.05 lọc `san_pham = 0` (công trình).
 *
 * Dữ liệu thực tế: **0 dòng** (tất cả 19 dòng cty 001 / 5 dòng cty 002 đều
 * `san_pham = 1`) → màn hình hiển thị đúng trạng thái rỗng.
 */
class Codmspct189005 extends Codmspct
{
    public const SAN_PHAM = '0';

    public string $pIsSP = self::SAN_PHAM;
}
