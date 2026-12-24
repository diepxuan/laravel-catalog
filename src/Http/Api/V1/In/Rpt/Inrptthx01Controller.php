<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\In\Rpt\Inrptthx01Resource;
use Diepxuan\Catalog\Queries\In\Rpt\Inrptthx01Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO `Inrptthx01` — **READ-ONLY**, đối xứng 1-1 với web `In\Rpt\Inrptthx01`.
 *
 * | Web                  | API                                  |
 * |----------------------|--------------------------------------|
 * | `In\Rpt\Inrptthx01`  | `Api\V1\In\Rpt\Inrptthx01Controller` |
 * | route `in.rpt.inrptthx01` | route `api.v1.in.rpt.inrptthx01` |
 * | Cùng gọi `Queries\In\Rpt\Inrptthx01Query`                       |
 *
 * ## Tham số lọc — xem `Inrptthx01Query`
 *
 * ## Trả cột động (`rows` + `columns`)
 *
 * Endpoint:
 * - GET /api/v1/in/rpt/inrptthx01   danh sách (phân trang)
 */
class Inrptthx01Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/in/rpt/inrptthx01
     */
    public function index(Request $request, Inrptthx01Query $query): JsonResponse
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
            'data'    => Inrptthx01Resource::collection($paged)->resolve($request),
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
