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

use Diepxuan\Catalog\Http\Api\V1\Gl\Rpt\Glrptnkc04Controller as BaseController;

/**
 * API BÁO CÁO `Glrptnkc04` — alias của `Gl\Rpt\Glrptnkc04`.
 *
 * Task 458: alias mỏng — dùng chung SP + view với `Gl\Rpt\Glrptnkc04`.
 * Controller này kế thừa toàn bộ logic từ base, chỉ khác route (module `So`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP. Xem `Glrptnkc04Query` (module `Gl`).
 */
class Glrptnkc04Controller extends BaseController
{
}
