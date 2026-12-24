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

use Diepxuan\Catalog\Http\Api\V1\So\Rpt\Arrptbccn05063026Controller as BaseController;

/**
 * API BÁO CÁO `Arrptbccn05063050` — alias của `So\Rpt\Arrptbccn05063026`.
 *
 * Task 458: alias mỏng — dùng chung SP + view với `So\Rpt\Arrptbccn05063026`.
 * Controller này kế thừa toàn bộ logic từ base, chỉ khác route (module `So`).
 *
 * **READ-ONLY** — báo cáo trả cột động từ SP. Xem `Arrptbccn05063026Query` (module `So`).
 */
final class Arrptbccn05063050Controller extends BaseController
{
}
