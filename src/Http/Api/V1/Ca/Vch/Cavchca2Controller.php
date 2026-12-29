<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Vch\Cavchca2DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Ca\Vch\Cavchca2Resource;
use Diepxuan\Catalog\Queries\Ca\Vch\Cavchca2Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **CAVchCA2** — **READ-ONLY**, đối xứng 1-1 với web `Ca\Vch\Cavchca2`.
 *
 * | Web                     | API                                |
 * |-------------------------|------------------------------------|
 * | `Ca\Vch\Cavchca2`    | `Api\V1\Ca\Vch\Cavchca2Controller` |
 * | route `ca.vch.cavchca2` | route `api.v1.ca.vch.cavchca2` |
 * | Cùng gọi `Queries\Ca\Vch\Cavchca2Query`                            |
 *
 * ## 7 tham số lọc (từ `asGLRptNKC03`)
 *
 * `ngay_ct1`, `ngay_ct2`, `tk_list`, `tkdu_list`, `ma_bp`, `ma_nt`,
 * `ma_cty`.
 *
 * Endpoint:
 * - GET /api/v1/ca/vch/cavchca2   danh sách (phân trang)
 */
class Cavchca2Controller
{
    /** Sub-resource: GET .../{id}/details (task 609). */
    public const SUB_RESOURCES = ['details' => 'details'];

    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/ca/vch/cavchca2
     */
    public function index(Request $request, Cavchca2Query $query): JsonResponse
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
            'data'    => Cavchca2Resource::collection($paged)->resolve($request),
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
     * GET /api/v1/ca/vch/cavchca2/{stt_rec}/details — chi tiết phiếu chi (CACT1).
     */
    public function details(string $sttRec, Request $request, Cavchca2Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->details($sttRec, \is_string($maCty) ? $maCty : null);

        return response()->json([
            'data' => Cavchca2DetailResource::collection($rows)->resolve($request),
            'meta' => ['total' => $rows->count()],
        ]);
    }
}
