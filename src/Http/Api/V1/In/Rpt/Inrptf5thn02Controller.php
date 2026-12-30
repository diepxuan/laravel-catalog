<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\In\Rpt\Inrptf5thn02Resource;
use Diepxuan\Catalog\Queries\In\Rpt\Inrptf5thn02Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Inrptf5thn02` — READ-ONLY, đối xứng web `In\Rpt\Inrptf5thn02` (task 492).
 *
 * Endpoint: GET /api/v1/in/rpt/inrptf5thn02
 */
class Inrptf5thn02Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Inrptf5thn02Query $query): JsonResponse
    {
        $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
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
            'data'    => Inrptf5thn02Resource::collection($paged)->resolve($request),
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
