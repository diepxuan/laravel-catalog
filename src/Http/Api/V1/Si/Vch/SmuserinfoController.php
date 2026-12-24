<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Si\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Si\Vch\SmuserinfoResource;
use Diepxuan\Catalog\Queries\Si\Vch\SmuserinfoQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **QUẢN LÝ NGƯỜI DÙNG** `SMUserInfo` — **READ-ONLY**, đối xứng 1-1 với web
 * `Si\Vch\Smuserinfo`.
 *
 * | Web                      | API                                   |
 * |--------------------------|---------------------------------------|
 * | `Si\Vch\Smuserinfo` (+ 2 alias) | `Api\V1\Si\Vch\SmuserinfoController` |
 * | route `si.vch.smuserinfo902002` | route `api.v1.si.vch.smuserinfo` |
 * | Cùng đọc bảng `SysUserInfo`                                       |
 *
 * ## 2 menu — cùng DLL
 *
 * | Menu | Route |
 * |---|---|
 * | `90.20.02` | `si.vch.smuserinfo902002` (Quản lý người sử dụng) |
 * | `90.20.08` | `si.vch.smuserinfo902008` (Đổi mật khẩu) |
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 * Ghi user dùng SP/DAO riêng — chưa audit, mở ở task riêng.
 *
 * ## Dữ liệu thật
 *
 * `SysUserInfo` **5 dòng**, `SysUserRight` **18 dòng** (cty 001).
 *
 * Endpoint:
 * - GET /api/v1/si/vch/smuserinfo   danh sách (`?search=`)
 */
class SmuserinfoController
{
    /**
     * GET /api/v1/si/vch/smuserinfo
     */
    public function index(Request $request, SmuserinfoQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $rows = $query->list(['search' => $validated['search'] ?? null]);

        return response()->json([
            'data'    => SmuserinfoResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total' => $rows->count(),
            ],
        ]);
    }
}
