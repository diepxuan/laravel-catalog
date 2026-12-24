<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Rpt\Carpttmnh01Resource;
use Diepxuan\Catalog\Queries\Ca\Rpt\Carpttmnh01Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO TIỀN MẶT `CARptTMNH01` — **READ-ONLY**, đối xứng 1-1 với web
 * `Ca\Rpt\Carpttmnh01`.
 *
 * | Web                      | API                                 |
 * |--------------------------|-------------------------------------|
 * | `Ca\Rpt\Carpttmnh01`  | `Api\V1\Ca\Rpt\Carpttmnh01Controller` |
 * | route `ca.rpt.carpttmnh01` | route `api.v1.ca.rpt.carpttmnh01` |
 * | Cùng gọi `Queries\Ca\Rpt\Carpttmnh01Query`                        |
 *
 * ## Trả cột động (`rows` + `columns`)
 *
 * Endpoint:
 * - GET /api/v1/ca/rpt/carpttmnh01   danh sách (phân trang)
 */
final class Carpttmnh01Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/ca/rpt/carpttmnh01
     */
    public function index(Request $request, Carpttmnh01Query $query): JsonResponse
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
            'data'    => Carpttmnh01Resource::collection($paged)->resolve($request),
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
