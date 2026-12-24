<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Proc;

use Diepxuan\Catalog\Http\Resources\V1\So\Proc\ArcdkhResource;
use Diepxuan\Catalog\Queries\So\Proc\ArcdkhQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **SỐ DƯ ĐẦU KỲ CÔNG NỢ KH** `ARCDKH` — **READ-ONLY**, đối xứng 1-1 với
 * web `So\Proc\Arcdkh`.
 *
 * | Web                  | API                                  |
 * |----------------------|--------------------------------------|
 * | `So\Proc\Arcdkh`     | `Api\V1\So\Proc\ArcdkhController`     |
 * | route `so.proc.arcdkh` | route `api.v1.so.proc.arcdkh`       |
 * | Cùng gọi `Queries\So\Proc\ArcdkhQuery`                                 |
 *
 * ## 2 module — 1 bảng — 2 route
 *
 * `So` (`so.proc.arcdkh`) + `Po` (`po.proc.arcdkh`) dùng chung SP
 * `asARGetCDKH` (**351 dòng** cty 001, năm 2026).
 *
 * ## 8 tham số SP
 *
 * `pMa_Cty`, `pNam`, `pTk`, `pMa_kh`, `pMa_hd`, `pMa_bp`, `pMa_spct`, `pLoai`.
 *
 * ## Chỉ đọc — web chỉ có bảng + ô tìm kiếm (`search` lọc client).
 *
 * Endpoint:
 * - GET /api/v1/so/proc/arcdkh   danh sách (`?nam=`, `?tk=`, `?ma_kh=`)
 */
class ArcdkhController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/so/proc/arcdkh
     */
    public function index(Request $request, ArcdkhQuery $query): JsonResponse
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
            'data'    => ArcdkhResource::collection($paged)->resolve($request),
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
