<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Co\Rpt;

use Diepxuan\Catalog\Http\Api\V1\In\Rpt\Inrptthx01Controller as BaseController;

/**
 * API BÁO CÁO `Inrptthx01` — alias của `In\Rpt\Inrptthx01`.
 *
 * Task 455/456/457: alias mỏng — dùng chung SP + view với `In\Rpt\Inrptthx01`.
 * Kế thừa toàn bộ logic base, chỉ khác route (module `Co`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP.
 */
class Inrptthx01Controller extends BaseController
{
}
