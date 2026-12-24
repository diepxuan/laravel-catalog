<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Vch;

use Diepxuan\Catalog\Http\Resources\V1\So\Vch\SotaoutResource;
use Diepxuan\Catalog\Queries\So\Vch\SotaoutQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **HOÁ ĐƠN ĐẦU RA** `SOTaOut` — **READ-ONLY**, đối xứng 1-1 với web
 * `So\Vch\Sotaout` (menu `06.10.03`).
 *
 * | Web                  | API                                   |
 * |----------------------|---------------------------------------|
 * | `So\Vch\Sotaout`     | `Api\V1\So\Vch\SotaoutController`      |
 * | route `so.vch.sotaout` | route `api.v1.so.vch.sotaout`        |
 * | Cùng gọi `Queries\So\Vch\SotaoutQuery`                                |
 *
 * ## ⚠️ BẮT BUỘC PHÂN TRANG — SP trả **84.932 dòng**
 *
 * `asGetTAOUT` (pMa_cty, pStt_rec='', pStt_rec0='', pStruct='0') →
 * **84.932 dòng** (cty 001). Web lọc client + cắt **500 dòng** đầu. API phân
 * trang `?page=&per_page=` (mặc định 50, tối đa 200).
 *
 * ## Bộ lọc (giống web)
 *
 * `search` (so_ct / ma_kh / ten_kh), `ma_cty`.
 *
 * Endpoint:
 * - GET /api/v1/so/vch/sotaout   danh sách (phân trang)
 */
final class SotaoutController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/so/vch/sotaout
     */
    public function index(Request $request, SotaoutQuery $query): JsonResponse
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
            'data'    => SotaoutResource::collection($paged)->resolve($request),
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
