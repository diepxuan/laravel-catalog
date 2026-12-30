<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\Glrptf5bccn02Resource;
use Diepxuan\Catalog\Queries\Gl\Rpt\Glrptf5bccn02Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API F5 BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ `F5ARRptBCCN02` — READ-ONLY (task 488).
 *
 * Endpoint: GET /api/v1/gl/rpt/glrptf5bccn02
 */
class Glrptf5bccn02Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Glrptf5bccn02Query $query): JsonResponse
    {
        $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'tk'       => ['nullable', 'string', 'max:20'],
            'ngay1'    => ['nullable', 'date'],
            'ngay2'    => ['nullable', 'date', 'after_or_equal:ngay1'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;

        $rows = $query->list($filters, $maCty);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Glrptf5bccn02Resource::collection($paged)->resolve($request),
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
