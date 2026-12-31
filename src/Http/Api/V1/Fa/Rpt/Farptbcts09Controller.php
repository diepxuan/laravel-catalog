<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Rpt\Farptbcts09Resource;
use Diepxuan\Catalog\Queries\Fa\Rpt\Farptbcts09Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Farptbcts09` — READ-ONLY, đối xứng web `Fa\Rpt\Farptbcts09` (task 118).
 *
 * Endpoint: GET /api/v1/gl/rpt/glrptnkc06
 */
class Farptbcts09Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Farptbcts09Query $query): JsonResponse
    {
        $request->validate([
            'ngay1' => ['nullable', 'date'],
            'ngay2' => ['nullable', 'date'],
            'ma_tscd' => ['nullable', 'string', 'max:30'],
            'ma_cc' => ['nullable', 'string', 'max:30'],
            'ma_bpsd' => ['nullable', 'string', 'max:20'],
            'loai' => ['nullable', 'integer'],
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
            'data'    => Farptbcts09Resource::collection($paged)->resolve($request),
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
