<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Proc;

use Diepxuan\Catalog\Http\Api\V1\So\Proc\ArcdkhController as BaseController;

/**
 * API **SỐ DƯ ĐẦU KỲ CÔNG NỢ** `ARCDKH` — alias module PO.
 *
 * Alias của `So\Proc\Arcdkh` — task 004. 1 bảng, dùng chung SP `asARGetCDKH`.
 *
 * **READ-ONLY** — web chỉ có bảng + ô tìm kiếm.
 */
final class ArcdkhController extends BaseController
{
}
