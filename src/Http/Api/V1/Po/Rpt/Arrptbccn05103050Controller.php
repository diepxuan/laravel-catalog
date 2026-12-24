<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Po\Rpt;

use Diepxuan\Catalog\Http\Api\V1\So\Rpt\Arrptbccn05063026Controller as BaseController;

/**
 * API BÁO CÁO `Arrptbccn05103050` — alias của `So\Rpt\Arrptbccn05063026`.
 *
 * Task 458: alias mỏng — dùng chung SP + view với `So\Rpt\Arrptbccn05063026`.
 * Controller này kế thừa toàn bộ logic từ base, chỉ khác route (module `Po`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP. Xem `Arrptbccn05063026Query` (module `So`).
 */
final class Arrptbccn05103050Controller extends BaseController
{
}
