<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Po\Rpt\Porptf5th02Resource;
use Diepxuan\Catalog\Queries\Po\Rpt\Porptf5th02Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Porptf5th02` — READ-ONLY, đối xứng web `Po\Rpt\Porptf5th02` (task 495).
 *
 * Endpoint: GET /api/v1/po/rpt/porptf5th02
 */
class Porptf5th02Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Porptf5th02Query $query): JsonResponse
    {
        $request->validate([
            'ma_cty' => ['nullable', 'string', 'max:100'],
            'loai' => ['nullable', 'string', 'max:100'],
            'ma_ct' => ['nullable', 'string', 'max:100'],
            'thang' => ['nullable', 'string', 'max:100'],
            'nam' => ['nullable', 'string', 'max:100'],
            'so_ky' => ['nullable', 'string', 'max:100'],
            'ma_nt' => ['nullable', 'string', 'max:100'],
            'ma_vt' => ['nullable', 'string', 'max:100'],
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
            'data'    => Porptf5th02Resource::collection($paged)->resolve($request),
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
