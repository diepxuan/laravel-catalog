<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\Glrptnkc01allResource;
use Diepxuan\Catalog\Queries\Gl\Rpt\Glrptnkc01allQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Glrptnkc01all` — READ-ONLY (task 330).
 * Endpoint: GET /api/v1/gl/rpt/glrptnkc01all
 */
class Glrptnkc01allController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Glrptnkc01allQuery $query): JsonResponse
    {
        $request->validate([
            'ngay_ct1' => ['nullable', 'date'],
            'ngay_ct2' => ['nullable', 'date'],
            'tk' => ['nullable', 'string', 'max:100'],
            'ma_nt' => ['nullable', 'string', 'max:100'],
            'stt_dong_nkc' => ['nullable', 'string', 'max:100'],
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
            'data'    => Glrptnkc01allResource::collection($paged)->resolve($request),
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
