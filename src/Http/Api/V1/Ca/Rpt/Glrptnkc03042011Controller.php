<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Rpt\Glrptnkc03042011Resource;
use Diepxuan\Catalog\Queries\Ca\Rpt\Glrptnkc03042011Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Glrptnkc03042011` — READ-ONLY (task 334).
 * Endpoint: GET /api/v1/ca/rpt/glrptnkc03042011
 */
class Glrptnkc03042011Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Glrptnkc03042011Query $query): JsonResponse
    {
        $request->validate([
            'ngay_ct1' => ['nullable', 'date'],
            'ngay_ct2' => ['nullable', 'date'],
            'tk_list' => ['nullable', 'string', 'max:100'],
            'tkdu_list' => ['nullable', 'string', 'max:100'],
            'ma_bp' => ['nullable', 'string', 'max:100'],
            'ma_nt' => ['nullable', 'string', 'max:100'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:200'],
        ]);

        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));
        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;

        $rows  = $query->list($filters, $maCty);
        $total = $rows->count();
        $paged = $rows->slice(($page - 1) * $perPage, $perPage)->values();

        return response()->json([
            'data'    => Glrptnkc03042011Resource::collection($paged)->resolve($request),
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
