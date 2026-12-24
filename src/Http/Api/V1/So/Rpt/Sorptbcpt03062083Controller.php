<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\So\Rpt;

use Diepxuan\Catalog\Http\Api\V1\So\Rpt\Sorptbcpt03062020Controller as BaseController;

/**
 * API BÁO CÁO `Sorptbcpt03062083` — alias của `So\Rpt\Sorptbcpt03062020`.
 *
 * Task 458: alias mỏng — dùng chung SP + view với `So\Rpt\Sorptbcpt03062020`.
 * Controller này kế thừa toàn bộ logic từ base, chỉ khác route (module `So`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP. Xem `Sorptbcpt03062020Query` (module `So`).
 */
final class Sorptbcpt03062083Controller extends BaseController
{
}
