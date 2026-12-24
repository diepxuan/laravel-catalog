<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Rpt;

use Diepxuan\Catalog\Http\Api\V1\In\Rpt\Inrptbkn04Controller as BaseController;

/**
 * API BÁO CÁO `Inrptbkn04` — alias của `In\Rpt\Inrptbkn04`.
 *
 * Task 455/456/457: alias mỏng — dùng chung SP + view với `In\Rpt\Inrptbkn04`.
 * Kế thừa toàn bộ logic base, chỉ khác route (module `Fa`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP.
 */
class Inrptbkn04Controller extends BaseController
{
}
