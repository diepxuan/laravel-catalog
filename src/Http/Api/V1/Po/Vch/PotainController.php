<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\PotainResource;
use Diepxuan\Catalog\Queries\Po\Vch\PotainQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **HOÁ ĐƠN GTGT ĐẦU VÀO** `POTaIn` — **READ-ONLY**, đối xứng 1-1 với web
 * `Po\Vch\Potain` (menu `10.10.53`).
 *
 * | Web                  | API                                  |
 * |----------------------|--------------------------------------|
 * | `Po\Vch\Potain`      | `Api\V1\Po\Vch\PotainController`      |
 * | route `po.vch.potain` | route `api.v1.po.vch.potain`         |
 * | Cùng gọi `Queries\Po\Vch\PotainQuery`                                |
 *
 * ## ⚠️ SP `asGetTain` BẮT BUỘC `stt_rec` — đọc bảng `Tain` trực tiếp
 *
 * `asGetTain` lọc theo `stt_rec` → để trống = 0 dòng. Web đọc trực tiếp bảng
 * `Tain` (**79 dòng** cty 001). API làm y hệt.
 *
 * ## Phân trang — web cắt 500 dòng
 *
 * Web `slice(0, 500)` + hiển thị tổng. API phân trang `?page=&per_page=`
 * (mặc định 50, tối đa 200), tổng trong `meta.total`.
 *
 * ## Bộ lọc
 *
 * `search` (so_ct / so_ct0 / ma_kh / ten_kh), `ma_cty`.
 *
 * Endpoint:
 * - GET /api/v1/po/vch/potain   danh sách (phân trang)
 */
final class PotainController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/po/vch/potain
     */
    public function index(Request $request, PotainQuery $query): JsonResponse
    {
        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;

        $rows = $query->list($filters, $maCty);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $pag    = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => PotainResource::collection($pag)->resolve($request),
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
