<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\GlrpttmbctcResource;
use Diepxuan\Catalog\Queries\Gl\Rpt\GlrpttmbctcQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **THUYẾT MINH BÁO CÁO TÀI CHÍNH** — **READ-ONLY**, 32 mẫu / 32 SP.
 *
 * | Web                            | API                                          |
 * |--------------------------------|----------------------------------------------|
 * | `Gl\Rpt\Glrpttmbctc`           | `Api\V1\Gl\Rpt\GlrpttmbctcController`        |
 * | route `gl.rpt.glrpttmbctc`     | route `api.v1.gl.rpt.glrpttmbctc`            |
 * | Cùng gọi `Queries\Gl\Rpt\GlrpttmbctcQuery`                                   |
 *
 * ## ⚠️ 32 mẫu — chọn bằng `?ma_mau=`
 *
 * | ma_mau | SP | rows (cty 002, pMau=200, kỳ 2016) |
 * |---|---|---:|
 * | `I` | `asGLRptBCTCTMI` | 51 |
 * | `IX` | `asGLRptBCTCTMIX` | 8 |
 * | `VI01`...`VIII`, `X` | `asGLRptBCTCTM*` | xem task 482 |
 *
 * ## ⚠️ `pMau` PHẢI là `'200'`, KHÔNG phải tên mẫu
 *
 * Giá trị `mau` thật trong `GlMauBctcTm*` = `'200'`. Truyền `'VII'`, `'X'`,
 * `'15'`, `'VI18'` → **0 dòng**. Web gửi `'200'` (mặc định của Query).
 *
 * Endpoint:
 * - GET /api/v1/gl/rpt/glrpttmbctc   danh sách (thêm `?ma_mau=I`, `?ma_cty=002`)
 */
final class GlrpttmbctcController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/gl/rpt/glrpttmbctc
     */
    public function index(Request $request, GlrpttmbctcQuery $query): JsonResponse
    {
        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;
        $maMau   = isset($filters['ma_mau']) && \is_string($filters['ma_mau'])
            ? $filters['ma_mau']
            : 'VII';

        $rows = $query->list($filters, $maCty, $maMau);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => GlrpttmbctcResource::collection($paged)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
                'ma_mau'       => $maMau,
                'ma_maus'      => $query->maMaus(),
            ],
        ]);
    }
}
