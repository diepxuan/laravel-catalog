<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Co\Rpt;

use Diepxuan\Catalog\Http\Api\V1\So\Rpt\Arrptbccn04Controller as BaseController;

/**
 * API BÁO CÁO `Arrptbccn04` — alias của `So\Rpt\Arrptbccn04`.
 *
 * Task 458: alias mỏng — dùng chung SP + view với `So\Rpt\Arrptbccn04`.
 * Controller này kế thừa toàn bộ logic từ base, chỉ khác route (module `Co`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP. Xem `Arrptbccn04Query` (module `So`).
 */
class Arrptbccn04Controller extends BaseController
{
}
