<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-10
 */

namespace Diepxuan\Catalog\Http\Api\V1\Po\Dict;

use Diepxuan\Catalog\Http\Api\V1\So\Dict\ArdmkhController as BaseController;

/**
 * API danh mục NHÀ CUNG CẤP — đối xứng 1-1 với màn web `Po\Dict\Ardmkh`.
 *
 * | Web                     | API                                  |
 * |-------------------------|--------------------------------------|
 * | `Po\Dict\Ardmkh`        | `Api\V1\Po\Dict\ArdmkhController`    |
 * | route `po.dict.ardmkh`  | route `api.v1.po.dict.ardmkh`        |
 * | uri `/simba/po/dict/ardmkh` | uri `/api/v1/po/dict/ardmkh`     |
 *
 * `ArDmKh` là MỘT bảng dùng chung cho khách hàng (AR), nhà cung cấp (AP) và
 * nhân viên (CA). Ba cờ `iskh` / `isncc` / `isnv` **độc lập** — một đối tượng
 * có thể đồng thời là cả ba. Vì vậy class này KHÔNG viết lại nghiệp vụ, chỉ
 * đổi `module()` để `asARGetDMKH` lọc theo `pModuleId = 'AP'`.
 *
 * Toàn bộ logic nằm ở `Queries\So\Dict\ArdmkhQuery` (dùng chung cả 3 module).
 *
 * Endpoint (kế thừa từ base):
 * - GET    /api/v1/po/dict/ardmkh           danh sách nhà cung cấp
 * - POST   /api/v1/po/dict/ardmkh           tạo mới (mặc định isncc = 1)
 * - GET    /api/v1/po/dict/ardmkh/{ma_kh}   chi tiết
 * - PUT    /api/v1/po/dict/ardmkh/{ma_kh}   cập nhật
 * - DELETE /api/v1/po/dict/ardmkh/{ma_kh}   xoá
 */
final class ArdmkhController extends BaseController
{
    /**
     * Module SimbaERP `AP` = nhà cung cấp (`isncc = 1`).
     *
     * Ghi đè `module()` của base là CÁCH DUY NHẤT khác biệt giữa 3 danh mục
     * AR/AP/CA — nghiệp vụ giữ nguyên một chỗ.
     */
    protected function module(): string
    {
        return 'AP';
    }
}
