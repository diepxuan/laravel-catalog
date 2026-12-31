<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Rpt\Farptbcpt10Resource;
use Diepxuan\Catalog\Queries\Fa\Rpt\Farptbcpt10Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Farptbcpt10` — READ-ONLY, đối xứng web `Fa\Rpt\Farptbcpt10` (task 249).
 *
 * Endpoint: GET /api/v1/gl/rpt/glrptnkc06
 */
class Farptbcpt10Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Farptbcpt10Query $query): JsonResponse
    {
        $request->validate([
            'ngay_dk' => ['nullable', 'date'],
            'ngay_ck' => ['nullable', 'date'],
            'ma_bpsd' => ['nullable', 'string', 'max:20'],
            'ma_cc' => ['nullable', 'string', 'max:30'],
            'ma_phi' => ['nullable', 'string', 'max:20'],
            'ma_spct' => ['nullable', 'string', 'max:30'],
            'tk_pb' => ['nullable', 'string', 'max:20'],
            'tk_cp' => ['nullable', 'string', 'max:20'],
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
            'data'    => Farptbcpt10Resource::collection($paged)->resolve($request),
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
