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

use Diepxuan\Catalog\Http\Resources\V1\Gl\Dict\GldmkcResource;
use Diepxuan\Catalog\Queries\Gl\Dict\GldmkcQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục BÚT TOÁN KẾT CHUYỂN TỰ ĐỘNG — **READ-ONLY**, đối xứng 1-1 với
 * web `Gl\Dict\Gldmkc`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Gl\Dict\Gldmkc`         | `Api\V1\Gl\Dict\GldmkcController`    |
 * | route `gl.dict.gldmkc`   | route `api.v1.gl.dict.gldmkc`        |
 * | uri `/simba/gl/dict/gldmkc` | uri `/api/v1/gl/dict/gldmkc`      |
 * | Cùng gọi `Queries\Gl\Dict\GldmkcQuery`                               |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web component **chỉ hiển thị** bảng (view không có nút thêm/sửa/xoá). API
 * đối xứng 1-1 nên cũng chỉ đọc. Bảng có khoá chính 6 cột nên định danh qua
 * URL phức tạp — xem `GldmkcQuery`.
 *
 * Endpoint (chỉ 2):
 * - GET    /api/v1/gl/dict/gldmkc          danh sách (?moduleid=GL|CO)
 * - GET    /api/v1/gl/dict/gldmkc/{id}    chi tiết
 */
class GldmkcController
{
    /**
     * Module mặc định khi client không truyền `?moduleid=`.
     *
     * Subclass `Co\Dict\GldmkcController` override thành `CO`. Xem
     * `docs/tasks/470` — 2 menu dùng chung bảng, `moduleid` quyết định dữ liệu.
     */
    protected function defaultModuleId(): string
    {
        return GldmkcQuery::DEFAULT_MODULE;
    }

    /**
     * GET /api/v1/gl/dict/gldmkc
     *
     * `?moduleid=` (mặc định theo module) — 2 menu dùng chung bảng.
     */
    public function index(Request $request, GldmkcQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'moduleid' => ['nullable', 'string', 'in:GL,CO,gl,co'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        return GldmkcResource::collection(
            $query->list(
                $validated['moduleid'] ?? $this->defaultModuleId(),
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/gl/dict/gldmkc/{id}
     */
    public function show(string $id, Request $request, GldmkcQuery $query): JsonResponse|GldmkcResource
    {
        $moduleid = $request->query('moduleid');

        $row = $query->findById(
            $id,
            \is_string($moduleid) ? $moduleid : $this->defaultModuleId(),
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy bút toán kết chuyển id '{$id}'.",
            ], 404);
        }

        return new GldmkcResource($row);
    }
}
