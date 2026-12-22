<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Co\Dict;

use Diepxuan\Catalog\Queries\Co\Dict\CodmspctQuery;

/**
 * API danh mục Sản phẩm — menu 18.90.01 — Sản phẩm.
 *
 * Alias của `CodmspctController` — cùng bảng `CoDmSpct`, lọc `san_pham = '1'`.
 * **READ-ONLY** (đối xứng web `Co\Dict\Codmspct189002`).
 *
 * Endpoint:
 * - GET /api/v1/co/dict/codmspct189002          danh sách
 * - GET /api/v1/co/dict/codmspct189002/{ma_spct} chi tiết
 */
final class Codmspct189002Controller extends CodmspctController
{
    /**
     * Lọc `san_pham = '1'` (Sản phẩm).
     */
    protected function defaultIsSp(): string
    {
        return CodmspctQuery::SAN_PHAM;
    }
}
