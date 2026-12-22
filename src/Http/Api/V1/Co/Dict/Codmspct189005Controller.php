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
 * API danh mục Công trình — menu 18.90.01 — Công trình.
 *
 * Alias của `CodmspctController` — cùng bảng `CoDmSpct`, lọc `san_pham = '0'`.
 * **READ-ONLY** (đối xứng web `Co\Dict\Codmspct189005`).
 *
 * Endpoint:
 * - GET /api/v1/co/dict/codmspct189005          danh sách
 * - GET /api/v1/co/dict/codmspct189005/{ma_spct} chi tiết
 */
final class Codmspct189005Controller extends CodmspctController
{
    /**
     * Lọc `san_pham = '0'` (Công trình).
     */
    protected function defaultIsSp(): string
    {
        return CodmspctQuery::CONG_TRINH;
    }
}
