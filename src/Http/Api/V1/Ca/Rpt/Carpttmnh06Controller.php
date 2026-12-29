<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Rpt\Carpttmnh06Resource;
use Diepxuan\Catalog\Queries\Ca\Rpt\Carpttmnh06Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API SỔ CHI TIẾT TIỀN VAY `CARptTMNH06` — READ-ONLY, đối xứng web
 * `Ca\Rpt\Carpttmnh06`.
 *
 * Task 615: bộ lọc radio VND/Ngoại tệ (`loai_nt`); VND khoá `ma_nt='VND'`.
 * SP `asCARptTMNH06` 6 tham số: pMa_cty, pNgay_ct1, pNgay_ct2, pTk, pMa_Ku, pMa_Nt.
 *
 * Endpoint: GET /api/v1/ca/rpt/carpttmnh06
 */
class Carpttmnh06Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Carpttmnh06Query $query): JsonResponse
    {
        $validated = $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'tk'       => ['nullable', 'string', 'max:20'],
            'ma_ku'    => ['nullable', 'string', 'max:20'],
            'ma_nt'    => ['nullable', 'string', 'max:10'],
            'loai_nt'  => ['nullable', 'string', 'in:VND,NT'],
            'ngay_ct1' => ['nullable', 'date'],
            'ngay_ct2' => ['nullable', 'date', 'after_or_equal:ngay_ct1'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        $page    = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);

        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;

        $rows = $query->list($filters, $maCty);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Carpttmnh06Resource::collection($paged)->resolve($request),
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
