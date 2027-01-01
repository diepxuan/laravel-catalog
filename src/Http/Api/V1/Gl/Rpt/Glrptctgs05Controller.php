<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\Glrptctgs05Resource;
use Diepxuan\Catalog\Queries\Gl\Rpt\Glrptctgs05Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Glrptctgs05` — READ-ONLY (task 306).
 * Endpoint: GET /api/v1/gl/rpt/glrptctgs05
 */
class Glrptctgs05Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Glrptctgs05Query $query): JsonResponse
    {
        $request->validate([
            'ngay_ct1' => ['nullable', 'date'],
            'ngay_ct2' => ['nullable', 'date'],
            'ngay_lo1' => ['nullable', 'date'],
            'ngay_lo2' => ['nullable', 'date'],
            'ma_ct' => ['nullable', 'string', 'max:100'],
            'tk' => ['nullable', 'string', 'max:100'],
            'tk_du' => ['nullable', 'string', 'max:100'],
            'nhom_kh' => ['nullable', 'string', 'max:100'],
            'ma_plkh1' => ['nullable', 'string', 'max:100'],
            'ma_plkh2' => ['nullable', 'string', 'max:100'],
            'ma_plkh3' => ['nullable', 'string', 'max:100'],
            'ma_kh' => ['nullable', 'string', 'max:100'],
            'so_ct1' => ['nullable', 'string', 'max:100'],
            'so_ct2' => ['nullable', 'string', 'max:100'],
            'so_lo1' => ['nullable', 'string', 'max:100'],
            'so_lo2' => ['nullable', 'string', 'max:100'],
            'ma_nt' => ['nullable', 'string', 'max:100'],
            'ma_hd' => ['nullable', 'string', 'max:100'],
            'ma_phi' => ['nullable', 'string', 'max:100'],
            'dien_giai' => ['nullable', 'string', 'max:100'],
            'ma_bp' => ['nullable', 'string', 'max:100'],
            'ma_spct' => ['nullable', 'string', 'max:100'],
            'ma_ku' => ['nullable', 'string', 'max:100'],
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
            'data'    => Glrptctgs05Resource::collection($paged)->resolve($request),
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
