<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\In\Rpt;

use Diepxuan\Catalog\Http\Api\V1\In\Rpt\Inrptctvt02142032Controller as BaseController;

/**
 * API BÁO CÁO `Inrptctvt02142005` — alias của `In\Rpt\Inrptctvt02142032`.
 *
 * Task 458: alias mỏng — dùng chung SP + view với `In\Rpt\Inrptctvt02142032`.
 * Controller này kế thừa toàn bộ logic từ base, chỉ khác route (module `In`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP. Xem `Inrptctvt02142032Query` (module `In`).
 */
final class Inrptctvt02142005Controller extends BaseController
{
}
