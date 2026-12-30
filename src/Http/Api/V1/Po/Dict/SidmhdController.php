<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Dict;

use Diepxuan\Catalog\Http\Api\V1\So\Dict\SidmhdController as BaseController;

/**
 * API danh mục HỢP ĐỒNG cho phân hệ PO — dùng chung logic SO (task 570).
 *
 * Web Po\Dict\Sidmhd extends So\Dict\Sidmhd; bảng SiDmHd dùng chung.
 * Kế thừa toàn bộ index/show/store/update/destroy.
 */
final class SidmhdController extends BaseController
{
    protected function module(): string
    {
        return 'PO';
    }
}
