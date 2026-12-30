<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\So\Rpt\SorptlailohopdongResource;
use Diepxuan\Catalog\Queries\So\Rpt\SorptlailohopdongQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Sorptlailohopdong` — READ-ONLY, đối xứng web `So\Rpt\Sorptlailohopdong` (task 497).
 *
 * Endpoint: GET /api/v1/so/rpt/sorptlailohopdong
 */
class SorptlailohopdongController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, SorptlailohopdongQuery $query): JsonResponse
    {
        $request->validate([
            'ngay1' => ['nullable', 'date'],
            'ngay2' => ['nullable', 'date'],
            'ma_hd' => ['nullable', 'string', 'max:100'],
            'ma_kh' => ['nullable', 'string', 'max:100'],            'tk_du__d_t' => ['nullable', 'string', 'max:100'],            'tk_du__c_p' => ['nullable', 'string', 'max:100'],            'tk_dt' => ['nullable', 'string', 'max:20'],
            'tkdu_dt' => ['nullable', 'string', 'max:20'],
            'tk_cp' => ['nullable', 'string', 'max:20'],
            'tkdu_cp' => ['nullable', 'string', 'max:20'],
            'psnc_dt' => ['nullable', 'string', 'max:20'],
            'psnc_cp' => ['nullable', 'string', 'max:20'],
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
            'data'    => SorptlailohopdongResource::collection($paged)->resolve($request),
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
