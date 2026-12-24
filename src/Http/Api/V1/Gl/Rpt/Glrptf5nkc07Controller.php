<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\Glrptf5nkc07Resource;
use Diepxuan\Catalog\Queries\Gl\Rpt\Glrptf5nkc07Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO F5 `Glrptf5nkc07` — **READ-ONLY**, đối xứng 1-1 với web
 * `Gl\Rpt\Glrptf5nkc07`.
 *
 * | Web                     | API                                  |
 * |-------------------------|--------------------------------------|
 * | `Gl\Rpt\Glrptf5nkc07`     | `Api\V1\Gl\Rpt\Glrptf5nkc07Controller` |
 * | route `gl.rpt.glrptf5nkc07` | route `api.v1.gl.rpt.glrptf5nkc07` |
 * | Cùng gọi `Queries\Gl\Rpt\Glrptf5nkc07Query`                            |
 *
 * ## 5 tham số lọc
 *
 * `tk`, `ngay_ct1`, `ngay_ct2`, `ma_nt` (SP: `pTk`, `Ngay_ct1`, `Ngay_ct2`,
 * `pMa_nt` — 2 tham số ngày KHÔNG có tiền tố `p`).
 *
 * ## Trả cột động (`rows` + `columns`)
 *
 * Endpoint:
 * - GET /api/v1/gl/rpt/glrptf5nkc07   danh sách (phân trang)
 */
final class Glrptf5nkc07Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/gl/rpt/glrptf5nkc07
     */
    public function index(Request $request, Glrptf5nkc07Query $query): JsonResponse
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
            'data'    => Glrptf5nkc07Resource::collection($paged)->resolve($request),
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
