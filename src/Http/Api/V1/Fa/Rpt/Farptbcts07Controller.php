<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Rpt\Farptbcts07Resource;
use Diepxuan\Catalog\Queries\Fa\Rpt\Farptbcts07Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Farptbcts07` — READ-ONLY, đối xứng web `Fa\Rpt\Farptbcts07` (task 120).
 *
 * Endpoint: GET /api/v1/gl/rpt/glrptnkc06
 */
class Farptbcts07Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Farptbcts07Query $query): JsonResponse
    {
        $request->validate([
            'ngay_ck' => ['nullable', 'date'],
            'ma_ts' => ['nullable', 'string', 'max:30'],
            'ma_nhts1' => ['nullable', 'string', 'max:20'],
            'ma_nhts2' => ['nullable', 'string', 'max:20'],
            'ma_nhts3' => ['nullable', 'string', 'max:20'],
            'ma_bpsd' => ['nullable', 'string', 'max:20'],
            'ma_phi' => ['nullable', 'string', 'max:20'],
            'ma_spct' => ['nullable', 'string', 'max:30'],
            'group1' => ['nullable', 'string', 'max:50'],
            'group2' => ['nullable', 'string', 'max:50'],
            'group3' => ['nullable', 'string', 'max:50'],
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
            'data'    => Farptbcts07Resource::collection($paged)->resolve($request),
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
