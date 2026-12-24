<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Co\Rpt;

use Diepxuan\Catalog\Http\Api\V1\In\Rpt\Inrptbkx04Controller as BaseController;

/**
 * API BÁO CÁO `Inrptbkx04` — alias của `In\Rpt\Inrptbkx04`.
 *
 * Task 455/456/457: alias mỏng — dùng chung SP + view với `In\Rpt\Inrptbkx04`.
 * Kế thừa toàn bộ logic base, chỉ khác route (module `Co`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP.
 */
class Inrptbkx04Controller extends BaseController
{
}
