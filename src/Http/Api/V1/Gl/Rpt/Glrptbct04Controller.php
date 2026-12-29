<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\Glrptbct04Resource;
use Diepxuan\Catalog\Queries\Gl\Rpt\Glrptbct04Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API TỜ KHAI THUẾ TNDN TẠM TÍNH `GLRptBCT04` — READ-ONLY, đối xứng web
 * `Gl\Rpt\Glrptbct04` (route `gl.rpt.glrptbct04`).
 *
 * Task 319. SP `asGLRptBCT04`: pMa_Cty, pNgay1, pNgay2, pMau.
 *
 * Endpoint: GET /api/v1/gl/rpt/glrptbct04
 */
class Glrptbct04Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Glrptbct04Query $query): JsonResponse
    {
        $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'ngay1'    => ['nullable', 'date'],
            'ngay2'    => ['nullable', 'date', 'after_or_equal:ngay1'],
            'mau'      => ['nullable', 'string', 'max:10'],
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
            'data'    => Glrptbct04Resource::collection($paged)->resolve($request),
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
