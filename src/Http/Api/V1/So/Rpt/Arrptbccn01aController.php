<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\So\Rpt\Arrptbccn01aResource;
use Diepxuan\Catalog\Queries\So\Rpt\Arrptbccn01aQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO `Arrptbccn01a` — **READ-ONLY**, đối xứng 1-1 với web `So\Rpt\Arrptbccn01a`.
 *
 * | Web                  | API                                  |
 * |----------------------|--------------------------------------|
 * | `So\Rpt\Arrptbccn01a`  | `Api\V1\So\Rpt\Arrptbccn01aController` |
 * | route `so.rpt.arrptbccn01a` | route `api.v1.so.rpt.arrptbccn01a` |
 * | Cùng gọi `Queries\So\Rpt\Arrptbccn01aQuery`                       |
 *
 * ## Trả cột động (`rows` + `columns`)
 *
 * Endpoint:
 * - GET /api/v1/so/rpt/arrptbccn01a   danh sách (phân trang)
 */
class Arrptbccn01aController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/so/rpt/arrptbccn01a
     */
    public function index(Request $request, Arrptbccn01aQuery $query): JsonResponse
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
            'data'    => Arrptbccn01aResource::collection($paged)->resolve($request),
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
