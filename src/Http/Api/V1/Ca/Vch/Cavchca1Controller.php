<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Vch\Cavchca1DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Ca\Vch\Cavchca1Resource;
use Diepxuan\Catalog\Queries\Ca\Vch\Cavchca1Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **CAVchCA1** — **READ-ONLY**, đối xứng 1-1 với web `Ca\Vch\Cavchca1`.
 *
 * | Web                     | API                                |
 * |-------------------------|------------------------------------|
 * | `Ca\Vch\Cavchca1`    | `Api\V1\Ca\Vch\Cavchca1Controller` |
 * | route `ca.vch.cavchca1` | route `api.v1.ca.vch.cavchca1` |
 * | Cùng gọi `Queries\Ca\Vch\Cavchca1Query`                            |
 *
 * ## 7 tham số lọc (từ `asGLRptNKC03`)
 *
 * `ngay_ct1`, `ngay_ct2`, `tk_list`, `tkdu_list`, `ma_bp`, `ma_nt`,
 * `ma_cty`.
 *
 * Endpoint:
 * - GET /api/v1/ca/vch/cavchca1   danh sách (phân trang)
 */
class Cavchca1Controller
{
    /** Sub-resource: GET .../{id}/details (task 608). */
    public const SUB_RESOURCES = ['details' => 'details'];

    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/ca/vch/cavchca1
     */
    public function index(Request $request, Cavchca1Query $query): JsonResponse
    {
        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;

        $rows = $query->list($filters, $maCty);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Cavchca1Resource::collection($paged)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    /**
     * GET /api/v1/ca/vch/cavchca1/{stt_rec}/details — chi tiết phiếu thu (CACT1).
     */
    public function details(string $sttRec, Request $request, Cavchca1Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->details($sttRec, \is_string($maCty) ? $maCty : null);

        return response()->json([
            'data' => Cavchca1DetailResource::collection($rows)->resolve($request),
            'meta' => ['total' => $rows->count()],
        ]);
    }
}
