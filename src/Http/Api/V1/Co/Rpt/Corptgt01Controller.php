<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Co\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Co\Rpt\Corptgt01Resource;
use Diepxuan\Catalog\Queries\Co\Rpt\Corptgt01Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Corptgt01` — READ-ONLY (task 344).
 * Endpoint: GET /api/v1/co/rpt/corptgt01
 */
class Corptgt01Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Corptgt01Query $query): JsonResponse
    {
        $request->validate([
            'ngay1' => ['nullable', 'date'],
            'ngay2' => ['nullable', 'date'],
            'ma_spct' => ['nullable', 'string', 'max:100'],
            'tk154' => ['nullable', 'string', 'max:100'],
            'ct_vt' => ['nullable', 'string', 'max:100'],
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
            'data'    => Corptgt01Resource::collection($paged)->resolve($request),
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
