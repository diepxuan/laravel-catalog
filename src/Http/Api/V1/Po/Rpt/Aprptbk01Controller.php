<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Po\Rpt\Aprptbk01Resource;
use Diepxuan\Catalog\Queries\Po\Rpt\Aprptbk01Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO **BẢNG KÊ HÓA ĐƠN PHẢI TRẢ** `APRptBK01` — **READ-ONLY**, đối xứng
 * 1-1 với web `Po\Rpt\Aprptbk01`.
 *
 * | Web                   | API                                  |
 * |-----------------------|--------------------------------------|
 * | `Po\Rpt\Aprptbk01`    | `Api\V1\Po\Rpt\Aprptbk01Controller`  |
 * | route `po.rpt.aprptbk01` | route `api.v1.po.rpt.aprptbk01`   |
 * | Cùng gọi `Queries\Po\Rpt\Aprptbk01Query`                               |
 *
 * ## ⚠️ 17 tham số filter PHẢI LÀ CHUỖI RỖNG `''` (không null)
 *
 * SP SQL động `case when @pX = ''` — NULL rơi nhánh else → **luôn 0 dòng**.
 * Query gửi `''` khi không truyền (giống web).
 *
 * ## 18 tham số lọc + 1 ma_cty
 *
 * `ngay1`, `ngay2`, `ma_kh`, `ma_vt`, `ma_nhvt`, `ma_kho`, `ma_lo`, `ma_phi`,
 * `ma_spct`, `ma_bp`, `ma_nt`, `ma_hd`, `so_pn`, `soct1`, `soct2`, `ma_plkh1`,
 * `ma_plkh2`, `ma_plkh3`, `ma_cty`.
 *
 * ## Dữ liệu thật
 *
 * Kỳ 2026-12: **17 dòng**; kỳ 2026 cả năm: **1.519 dòng**.
 *
 * Endpoint:
 * - GET /api/v1/po/rpt/aprptbk01?ngay1=&ngay2=&per_page=
 */
final class Aprptbk01Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/po/rpt/aprptbk01
     */
    public function index(Request $request, Aprptbk01Query $query): JsonResponse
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
            'data'    => Aprptbk01Resource::collection($paged)->resolve($request),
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
