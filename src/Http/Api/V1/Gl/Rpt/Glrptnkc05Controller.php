<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\Glrptnkc05Resource;
use Diepxuan\Catalog\Queries\Gl\Rpt\Glrptnkc05Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO `Glrptnkc05` — **READ-ONLY**, đối xứng 1-1 với web `Gl\Rpt\Glrptnkc05`.
 *
 * | Web                  | API                                  |
 * |----------------------|--------------------------------------|
 * | `Gl\Rpt\Glrptnkc05`  | `Api\V1\Gl\Rpt\Glrptnkc05Controller` |
 * | route `gl.rpt.glrptnkc05` | route `api.v1.gl.rpt.glrptnkc05` |
 * | Cùng gọi `Queries\Gl\Rpt\Glrptnkc05Query`                       |
 *
 * ## Tham số lọc — xem `Glrptnkc05Query`
 *
 * ## Trả cột động (`rows` + `columns`)
 *
 * Endpoint:
 * - GET /api/v1/gl/rpt/glrptnkc05   danh sách (phân trang)
 */
class Glrptnkc05Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/gl/rpt/glrptnkc05
     */
    public function index(Request $request, Glrptnkc05Query $query): JsonResponse
    {
        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;

        $rows = $query->list($filters, $maCty);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Glrptnkc05Resource::collection($paged)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }
}
