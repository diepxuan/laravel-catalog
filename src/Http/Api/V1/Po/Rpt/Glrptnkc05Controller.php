<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Rpt;

use Diepxuan\Catalog\Http\Api\V1\Gl\Rpt\Glrptnkc05Controller as BaseController;

/**
 * API BÁO CÁO `Glrptnkc05` — alias của `Gl\Rpt\Glrptnkc05`.
 *
 * Task 455/456/457: alias mỏng — dùng chung SP + view với `Gl\Rpt\Glrptnkc05`.
 * Kế thừa toàn bộ logic base, chỉ khác route (module `Po`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP.
 */
class Glrptnkc05Controller extends BaseController
{
}
