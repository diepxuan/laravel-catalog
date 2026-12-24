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

use Diepxuan\Catalog\Http\Api\V1\Gl\Rpt\Glrptbk01Controller as BaseController;

/**
 * API BÁO CÁO `Glrptbk01176002` — alias của `Gl\Rpt\Glrptbk01`.
 *
 * Task 458: alias mỏng — dùng chung SP + view với `Gl\Rpt\Glrptbk01`.
 * Controller này kế thừa toàn bộ logic từ base, chỉ khác route (module `Co`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP. Xem `Glrptbk01Query` (module `Gl`).
 */
final class Glrptbk01176002Controller extends BaseController
{
}
