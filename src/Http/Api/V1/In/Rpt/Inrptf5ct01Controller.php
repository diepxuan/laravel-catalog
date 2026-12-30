<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\In\Rpt\Inrptf5ct01Resource;
use Diepxuan\Catalog\Queries\In\Rpt\Inrptf5ct01Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Inrptf5ct01` — READ-ONLY, đối xứng web `In\Rpt\Inrptf5ct01` (task 499).
 *
 * Endpoint: GET /api/v1/in/rpt/inrptf5ct01
 */
class Inrptf5ct01Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Inrptf5ct01Query $query): JsonResponse
    {
        $request->validate([
            'ngay1' => ['nullable', 'date'],
            'ngay2' => ['nullable', 'date'],
            'ma_vt' => ['nullable', 'string', 'max:100'],
            'ma_kho' => ['nullable', 'string', 'max:100'],
            'ma_khon' => ['nullable', 'string', 'max:100'],
            'ma_vitri' => ['nullable', 'string', 'max:100'],
            'ma_kh' => ['nullable', 'string', 'max:100'],
            'ma_bp' => ['nullable', 'string', 'max:100'],
            'ma_hd' => ['nullable', 'string', 'max:100'],
            'tk_du' => ['nullable', 'string', 'max:100'],
            'ma_ct' => ['nullable', 'string', 'max:100'],
            'nxt' => ['nullable', 'string', 'max:100'],
            'psdc' => ['nullable', 'string', 'max:20'],
            'ma_nhkh' => ['nullable', 'string', 'max:100'],
            'ma_dangnx' => ['nullable', 'string', 'max:100'],
            'ma_nhvt' => ['nullable', 'string', 'max:100'],
            'tk_vt' => ['nullable', 'string', 'max:100'],
            'ma_spct' => ['nullable', 'string', 'max:100'],
            'loai_gd' => ['nullable', 'string', 'max:100'],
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
            'data'    => Inrptf5ct01Resource::collection($paged)->resolve($request),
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
