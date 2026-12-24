<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Vch\Glpost2glkcResource;
use Diepxuan\Catalog\Queries\Gl\Vch\Glpost2glkcQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **KẾT CHUYỂN TỰ ĐỘNG** `GLPost2GLKC` — **READ-ONLY**, đối xứng 1-1 với
 * web `Gl\Vch\Glpost2glkc`.
 *
 * | Web                        | API                                     |
 * |----------------------------|-----------------------------------------|
 * | `Gl\Vch\Glpost2glkc`       | `Api\V1\Gl\Vch\Glpost2glkcController`    |
 * | route `gl.vch.glpost2glkc` | route `api.v1.gl.vch.glpost2glkc`        |
 * | Cùng gọi `Queries\Gl\Vch\Glpost2glkcQuery`                                |
 *
 * ## 2 menu — cùng DLL, khác `moduleid`
 *
 * | Menu | Route | moduleid |
 * |---|---|---|
 * | `02.10.05` | `gl.vch.glpost2glkc` | `GL` |
 * | `18.10.02` | `co.vch.glpost2glkc` | `CO` |
 *
 * API nhận `?module_id=GL|CO` (mặc định `GL`). Alias `Co` controller override
 * `MODULE_ID` — xem `Co\Vch\Glpost2glkcController`.
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * `asGLCrtKC` (tạo, INSERT=1/UPDATE=2) + `asGLDelKC` (xoá) tồn tại nhưng màn
 * hình **chưa gắn nút tạo/xoá** → API chỉ đọc.
 *
 * Endpoint:
 * - GET /api/v1/gl/vch/glpost2glkc?module_id=GL   danh sách (phân trang)
 */
class Glpost2glkcController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * Moduleid mặc định cho route này (GL). Alias CO override thành `CO`.
     */
    protected function moduleId(): string
    {
        return Glpost2glkcQuery::MODULE_ID;
    }

    /**
     * GET /api/v1/gl/vch/glpost2glkc
     */
    public function index(Request $request, Glpost2glkcQuery $query): JsonResponse
    {
        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;
        $moduleId = isset($filters['module_id']) && \is_string($filters['module_id'])
            ? $filters['module_id']
            : $this->moduleId();

        $rows = $query->list($moduleId, $maCty);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Glpost2glkcResource::collection($paged)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
                'module_id'    => $moduleId,
            ],
        ]);
    }
}
