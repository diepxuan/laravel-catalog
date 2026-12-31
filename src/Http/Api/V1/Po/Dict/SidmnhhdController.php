<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Po\Dict;

use Diepxuan\Catalog\Http\Api\V1\So\Dict\SidmnhhdController as BaseController;

/**
 * API danh mục NHÓM HỢP ĐỒNG — alias của `So\Dict\Sidmnhhd` (module `Po`).
 *
 * Task 084: 1 bảng `SiDmNhHd` dùng chung 3 menu (So/Po/In). Controller này
 * kế thừa toàn bộ logic base, chỉ khác route module `Po`.
 *
 * **READ-ONLY** — web chỉ hiển thị bảng.
 */
final class SidmnhhdController extends BaseController
{
    protected function module(): string
    {
        return 'PO';
    }
}
