<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\Glrptbcpt05Resource;
use Diepxuan\Catalog\Queries\Gl\Rpt\Glrptbcpt05Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Glrptbcpt05` — READ-ONLY, đối xứng web `Gl\Rpt\Glrptbcpt05` (task 291).
 *
 * Endpoint: GET /api/v1/gl/rpt/glrptnkc06
 */
class Glrptbcpt05Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Glrptbcpt05Query $query): JsonResponse
    {
        $request->validate([
            'nam' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'tk' => ['nullable', 'string', 'max:20'],
            'ma_phi' => ['nullable', 'string', 'max:20'],
            'ma_bp' => ['nullable', 'string', 'max:20'],
            'ma_spct' => ['nullable', 'string', 'max:30'],
            'ngay1' => ['nullable', 'date'],
            'ngay2' => ['nullable', 'date'],
            'group1' => ['nullable', 'string', 'max:50'],
            'group2' => ['nullable', 'string', 'max:50'],
            'group3' => ['nullable', 'string', 'max:50'],
            'group4' => ['nullable', 'string', 'max:50'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:200'],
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
            'data'    => Glrptbcpt05Resource::collection($paged)->resolve($request),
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
