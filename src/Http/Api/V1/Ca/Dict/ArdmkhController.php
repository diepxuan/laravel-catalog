<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-10
 */

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Dict;

use Diepxuan\Catalog\Http\Api\V1\So\Dict\ArdmkhController as BaseController;

/**
 * API danh mục NHÂN VIÊN — đối xứng 1-1 với màn web `Ca\Dict\Ardmkh`.
 *
 * | Web                          | API                                |
 * |------------------------------|------------------------------------|
 * | `Ca\Dict\Ardmkh`             | `Api\V1\Ca\Dict\ArdmkhController`  |
 * | route `ca.dict.ardmkh`       | route `api.v1.ca.dict.ardmkh`      |
 * | uri `/simba/ca/dict/ardmkh`  | uri `/api/v1/ca/dict/ardmkh`       |
 *
 * `ArDmKh` là MỘT bảng dùng chung cho khách hàng (AR), nhà cung cấp (AP) và
 * nhân viên (CA). Ba cờ `iskh` / `isncc` / `isnv` **độc lập** — một đối tượng
 * có thể đồng thời là cả ba. Class này chỉ đổi `module()` để `asARGetDMKH`
 * lọc theo `pModuleId = 'CA'`.
 *
 * Toàn bộ logic nằm ở `Queries\So\Dict\ArdmkhQuery` (dùng chung cả 3 module).
 *
 * Endpoint (kế thừa từ base):
 * - GET    /api/v1/ca/dict/ardmkh           danh sách nhân viên
 * - POST   /api/v1/ca/dict/ardmkh           tạo mới (mặc định isnv = 1)
 * - GET    /api/v1/ca/dict/ardmkh/{ma_kh}   chi tiết
 * - PUT    /api/v1/ca/dict/ardmkh/{ma_kh}   cập nhật
 * - DELETE /api/v1/ca/dict/ardmkh/{ma_kh}   xoá
 */
final class ArdmkhController extends BaseController
{
    /**
     * Module SimbaERP `CA` = nhân viên (`isnv = 1`).
     *
     * Đây là điểm khác biệt DUY NHẤT so với `So` (AR) và `Po` (AP) — nghiệp vụ
     * giữ nguyên một chỗ trong `ArdmkhQuery`.
     */
    protected function module(): string
    {
        return 'CA';
    }
}
