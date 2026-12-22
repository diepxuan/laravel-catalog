<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Dict;

/**
 * API danh mục KHOẢN MỤC PHÍ — menu `901020`.
 *
 * Alias của `SidmphiController` — cùng bảng `SiDmPhi`, cùng 2 menu
 * (17.90.04 = 179004, 90.10.20 = 901020).
 *
 * **READ-ONLY** — 2 endpoint:
 * - GET /api/v1/gl/dict/sidmphi901020          danh sách
 * - GET /api/v1/gl/dict/sidmphi901020/{ma_phi}  chi tiết
 */
final class Sidmphi901020Controller extends SidmphiController
{
}
