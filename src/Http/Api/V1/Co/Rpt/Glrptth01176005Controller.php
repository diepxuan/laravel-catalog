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

use Diepxuan\Catalog\Http\Api\V1\Gl\Rpt\Glrptth01Controller as BaseController;

/**
 * API BÁO CÁO `Glrptth01176005` — alias của `Gl\Rpt\Glrptth01`.
 *
 * Task 458: alias mỏng — dùng chung SP + view với `Gl\Rpt\Glrptth01`.
 * Controller này kế thừa toàn bộ logic từ base, chỉ khác route (module `Co`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP. Xem `Glrptth01Query` (module `Gl`).
 */
final class Glrptth01176005Controller extends BaseController
{
}
