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

use Diepxuan\Catalog\Http\Api\V1\So\Dict\SidmbpController as BaseController;

/**
 * API danh mục BỘ PHẬN — module Gl, menu `90.10.23`.
 *
 * Alias của `So\Dict\Sidmbp` (extends → cùng logic + cùng bảng `SiDmBp`).
 * Web route: `gl.dict.sidmbp` · API route: `api.v1.gl.dict.sidmbp`.
 *
 * **READ-ONLY** — 2 endpoint:
 * - GET /api/v1/gl/dict/sidmbp          danh sách
 * - GET /api/v1/gl/dict/sidmbp/{ma_bp}  chi tiết
 */
final class SidmbpController extends BaseController
{
}
