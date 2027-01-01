<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\Glrptbctccdtf03bResource;
use Diepxuan\Catalog\Queries\Gl\Rpt\Glrptbctccdtf03bQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Glrptbctccdtf03b` — READ-ONLY (task 142).
 * Endpoint: GET /api/v1/gl/rpt/glrptbctccdtf03b
 */
class Glrptbctccdtf03bController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Glrptbctccdtf03bQuery $query): JsonResponse
    {
        $request->validate([
            'ngay1' => ['nullable', 'date'],
            'ngay2' => ['nullable', 'date'],
            'tk_xl' => ['nullable', 'string', 'max:100'],
            'tk_tb' => ['nullable', 'string', 'max:100'],
            'tk_bt' => ['nullable', 'string', 'max:100'],
            'tk_ql' => ['nullable', 'string', 'max:100'],
            'tk_tv' => ['nullable', 'string', 'max:100'],
            'tk_khac' => ['nullable', 'string', 'max:100'],
            'ma_spct' => ['nullable', 'string', 'max:100'],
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
            'data'    => Glrptbctccdtf03bResource::collection($paged)->resolve($request),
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
