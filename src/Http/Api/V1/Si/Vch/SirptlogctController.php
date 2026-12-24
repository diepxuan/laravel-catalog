<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Si\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Si\Vch\SirptlogctResource;
use Diepxuan\Catalog\Queries\Si\Vch\SirptlogctQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **THỐNG KÊ CẬP NHẬT CHỨNG TỪ** `SIRptLOGCT` — **READ-ONLY**, đối xứng
 * 1-1 với web `Si\Vch\Sirptlogct`.
 *
 * | Web                      | API                                   |
 * |--------------------------|---------------------------------------|
 * | `Si\Vch\Sirptlogct`      | `Api\V1\Si\Vch\SirptlogctController`   |
 * | route `si.vch.sirptlogct` | route `api.v1.si.vch.sirptlogct`      |
 * | Cùng gọi `Queries\Si\Vch\SirptlogctQuery`                               |
 *
 * ## ⚠️ SP `asSIRptLogCt` NÉM LỖI — đọc bảng `LogCt` trực tiếp
 *
 * SP báo `Invalid column name 'stt_rec'` → web đọc trực tiếp bảng `LogCt`
 * (91.793 dòng cty 001, 86 dòng cty 002). API làm y hệt.
 *
 * ## Phân trang — web cắt 300 dòng
 *
 * Web `limit(300)` + hiển thị tổng. API phân trang `?page=&per_page=`
 * (mặc định 50, tối đa 200), tổng trong `meta.total`.
 *
 * ## 5 bộ lọc (giống web)
 *
 * `ma_ct`, `action`, `date_from`, `date_to`, `search`, `ma_cty`.
 *
 * Endpoint:
 * - GET /api/v1/si/vch/sirptlogct   danh sách (phân trang)
 */
final class SirptlogctController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/si/vch/sirptlogct
     */
    public function index(Request $request, SirptlogctQuery $query): JsonResponse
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
            'data'    => SirptlogctResource::collection($paged)->resolve($request),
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
