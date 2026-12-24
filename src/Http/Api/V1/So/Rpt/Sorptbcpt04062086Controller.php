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

use Diepxuan\Catalog\Http\Api\V1\So\Rpt\Sorptbcpt04062023Controller as BaseController;

/**
 * API BÁO CÁO `Sorptbcpt04062086` — alias của `So\Rpt\Sorptbcpt04062023`.
 *
 * Task 458: alias mỏng — dùng chung SP + view với `So\Rpt\Sorptbcpt04062023`.
 * Controller này kế thừa toàn bộ logic từ base, chỉ khác route (module `So`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP. Xem `Sorptbcpt04062023Query` (module `So`).
 */
final class Sorptbcpt04062086Controller extends BaseController
{
}
