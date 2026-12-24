<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Dict;

use Diepxuan\Catalog\Http\Api\V1\Co\Dict\CodmspctController as BaseController;
use Diepxuan\Catalog\Queries\Co\Dict\CodmspctQuery;

/**
 * API **DANH MỤC SẢN PHẨM / CÔNG TRÌNH** module IN — menu `14.90.23`.
 *
 * Task 167: alias cùa `Co\Dict\Codmspct` (dùng chung bảng `CODMSPCT` + SP
 * `asCOGetDMSPCT`). Kế thừa `Api\V1\Co\Dict\CodmspctController`.
 *
 * **READ-ONLY** — cùng hành vi, chỉ khác route module IN.
 *
 * Endpoint:
 * - GET /api/v1/in/dict/codmspct          danh sách
 * - GET /api/v1/in/dict/codmspct/{ma_spct} chi tiết
 */
final class CodmspctController extends BaseController
{
    /**
     * Lọc `san_pham = '1'` (Sản phẩm) — như route base.
     */
    protected function defaultIsSp(): string
    {
        return CodmspctQuery::SAN_PHAM;
    }
}
