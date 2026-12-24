<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\In\Rpt\Inrptbkx04Resource;
use Diepxuan\Catalog\Queries\In\Rpt\Inrptbkx04Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO `Inrptbkx04` — **READ-ONLY**, đối xứng 1-1 với web `In\Rpt\Inrptbkx04`.
 *
 * | Web                  | API                                  |
 * |----------------------|--------------------------------------|
 * | `In\Rpt\Inrptbkx04`  | `Api\V1\In\Rpt\Inrptbkx04Controller` |
 * | route `in.rpt.inrptbkx04` | route `api.v1.in.rpt.inrptbkx04` |
 * | Cùng gọi `Queries\In\Rpt\Inrptbkx04Query`                       |
 *
 * ## Tham số lọc — xem `Inrptbkx04Query`
 *
 * ## Trả cột động (`rows` + `columns`)
 *
 * Endpoint:
 * - GET /api/v1/in/rpt/inrptbkx04   danh sách (phân trang)
 */
class Inrptbkx04Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/in/rpt/inrptbkx04
     */
    public function index(Request $request, Inrptbkx04Query $query): JsonResponse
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
            'data'    => Inrptbkx04Resource::collection($paged)->resolve($request),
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
