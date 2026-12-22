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

use Diepxuan\Catalog\Http\Api\V1\Gl\Dict\GldmkcController as BaseController;

/**
 * API danh mục BÚT TOÁN KẾT CHUYỂN TỰ ĐỘNG — module CO.
 *
 * Đối xứng 1-1 với web alias `Co\Dict\Gldmkc` (extends `Gl\Dict\Gldmkc`).
 * Menu `18.90.17` → `co.dict.gldmkc`. Cùng DLL/bảng/SP với GL — chỉ khác
 * `moduleid` (`CO`).
 *
 * Cùng logic với `Api\V1\Gl\Dict\GldmkcController` — **READ-ONLY**, 2 endpoint:
 * - GET /api/v1/co/dict/gldmkc          danh sách (mặc định moduleid=CO)
 * - GET /api/v1/co/dict/gldmkc/{id}     chi tiết
 */
final class GldmkcController extends BaseController
{
    /**
     * Module mặc định cho route CO — `CO` (khác với GL là `GL`).
     */
    protected function defaultModuleId(): string
    {
        return 'CO';
    }
}
