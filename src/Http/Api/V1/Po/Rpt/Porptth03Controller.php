<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Po\Rpt\Porptth03Resource;
use Diepxuan\Catalog\Queries\Po\Rpt\Porptth03Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API báo cáo `Porptth03` — READ-ONLY (task 072).
 * Endpoint: GET /api/v1/po/rpt/porptth03
 */
class Porptth03Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Porptth03Query $query): JsonResponse
    {
        $request->validate([
            'ngay1' => ['nullable', 'date'],
            'ngay2' => ['nullable', 'date'],
            'ma_kh' => ['nullable', 'string', 'max:100'],
            'ma_nhkh' => ['nullable', 'string', 'max:100'],
            'ma_plkh1' => ['nullable', 'string', 'max:100'],
            'ma_plkh2' => ['nullable', 'string', 'max:100'],
            'ma_plkh3' => ['nullable', 'string', 'max:100'],
            'ma_hd' => ['nullable', 'string', 'max:100'],
            'ma_kho' => ['nullable', 'string', 'max:100'],
            'ma_vitri' => ['nullable', 'string', 'max:100'],
            'ma_vt' => ['nullable', 'string', 'max:100'],
            'ma_nhvt' => ['nullable', 'string', 'max:100'],
            'ma_nt' => ['nullable', 'string', 'max:100'],
            'ma_nhhd' => ['nullable', 'string', 'max:100'],
            'ma_plvt1' => ['nullable', 'string', 'max:100'],
            'ma_plvt2' => ['nullable', 'string', 'max:100'],
            'ma_plvt3' => ['nullable', 'string', 'max:100'],
            'ma_lo' => ['nullable', 'string', 'max:100'],
            'ma_phi' => ['nullable', 'string', 'max:100'],
            'ma_httt' => ['nullable', 'string', 'max:100'],
            'ma_tt' => ['nullable', 'string', 'max:100'],
            'ma_spct' => ['nullable', 'string', 'max:100'],
            'soct1' => ['nullable', 'string', 'max:100'],
            'soct2' => ['nullable', 'string', 'max:100'],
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
            'data'    => Porptth03Resource::collection($paged)->resolve($request),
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
