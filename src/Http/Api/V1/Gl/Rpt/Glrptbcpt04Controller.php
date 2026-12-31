<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\Glrptbcpt04Resource;
use Diepxuan\Catalog\Queries\Gl\Rpt\Glrptbcpt04Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Glrptbcpt04` — READ-ONLY, đối xứng web `Gl\Rpt\Glrptbcpt04` (task 290).
 *
 * Endpoint: GET /api/v1/gl/rpt/glrptnkc06
 */
class Glrptbcpt04Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Glrptbcpt04Query $query): JsonResponse
    {
        $request->validate([
            'nam' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'thang1' => ['nullable', 'integer', 'min:1', 'max:12'],
            'thang2' => ['nullable', 'integer', 'min:1', 'max:12'],
            'quy_thang' => ['nullable', 'string', 'max:5'],
            'mau' => ['nullable', 'string', 'max:10'],
            'ma_bp' => ['nullable', 'string', 'max:20'],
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
            'data'    => Glrptbcpt04Resource::collection($paged)->resolve($request),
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
