<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\In\Rpt\Inrptcd02Resource;
use Diepxuan\Catalog\Queries\In\Rpt\Inrptcd02Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Inrptcd02` — READ-ONLY (task 108).
 * Endpoint: GET /api/v1/in/rpt/inrptcd02
 */
class Inrptcd02Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Inrptcd02Query $query): JsonResponse
    {
        $request->validate([
            'ma_vt' => ['nullable', 'string', 'max:100'],
            'ma_kho' => ['nullable', 'string', 'max:100'],
            'ma_vitri' => ['nullable', 'string', 'max:100'],
            'tk_vt' => ['nullable', 'string', 'max:100'],
            'ma_nhvt' => ['nullable', 'string', 'max:100'],
            'ngay' => ['nullable', 'date'],
            'd_v_t' => ['nullable', 'string', 'max:100'],
            'ngoai_te' => ['nullable', 'string', 'max:100'],
            'dk_ck' => ['nullable', 'string', 'max:100'],
            'ma_lo' => ['nullable', 'string', 'max:100'],
            'qua_toi_thieu' => ['nullable', 'string', 'max:100'],
            'qua_toi_da' => ['nullable', 'string', 'max:100'],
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
            'data'    => Inrptcd02Resource::collection($paged)->resolve($request),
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
