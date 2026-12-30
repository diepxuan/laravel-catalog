<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Dict;

use Diepxuan\Catalog\Http\Api\V1\So\Dict\SidmhdController as BaseController;

/**
 * API danh mục HỢP ĐỒNG cho phân hệ IN — dùng chung logic SO (task 570).
 *
 * Web In\Dict\Sidmhd extends So\Dict\Sidmhd; bảng SiDmHd dùng chung.
 * Kế thừa toàn bộ index/show/store/update/destroy.
 */
final class SidmhdController extends BaseController
{
    protected function module(): string
    {
        return 'IN';
    }
}
