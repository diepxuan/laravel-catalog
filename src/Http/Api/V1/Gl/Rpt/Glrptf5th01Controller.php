<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\Glrptf5th01Resource;
use Diepxuan\Catalog\Queries\Gl\Rpt\Glrptf5th01Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO F5 `Glrptf5th01` — **READ-ONLY**, đối xứng 1-1 với web
 * `Gl\Rpt\Glrptf5th01`.
 *
 * | Web                     | API                                  |
 * |-------------------------|--------------------------------------|
 * | `Gl\Rpt\Glrptf5th01`     | `Api\V1\Gl\Rpt\Glrptf5th01Controller` |
 * | route `gl.rpt.glrptf5th01` | route `api.v1.gl.rpt.glrptf5th01` |
 * | Cùng gọi `Queries\Gl\Rpt\Glrptf5th01Query`                            |
 *
 * ## ⚠️ BẮT BUỘC PHÂN TRANG — SP trả **42.152 dòng**
 *
 * Web giới hạn **300 dòng** (Livewire payload). API phân trang `?page=&per_page=`
 * (mặc định 50, tối đa 200), tổng trong `meta.total`.
 *
 * ## 20 tham số lọc
 *
 * Xem `Glrptf5th01Query` — map query → SP `AsGLRptF5TH01`.
 *
 * Endpoint:
 * - GET /api/v1/gl/rpt/glrptf5th01   danh sách (phân trang)
 */
final class Glrptf5th01Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/gl/rpt/glrptf5th01
     */
    public function index(Request $request, Glrptf5th01Query $query): JsonResponse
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
            'data'    => Glrptf5th01Resource::collection($paged)->resolve($request),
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
