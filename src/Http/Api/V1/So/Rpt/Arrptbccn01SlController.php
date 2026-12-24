<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\So\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\So\Rpt\Arrptbccn01SlResource;
use Diepxuan\Catalog\Queries\So\Rpt\Arrptbccn01SlQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **SỔ CHI TIẾT CÔNG NỢ MỘT KHÁCH HÀNG — CÓ SỐ LƯỢNG** — **READ-ONLY**,
 * đối xứng 1-1 với web `So\Rpt\Arrptbccn01Sl`.
 *
 * | Web                          | API                                         |
 * |------------------------------|---------------------------------------------|
 * | `So\Rpt\Arrptbccn01Sl`       | `Api\V1\So\Rpt\Arrptbccn01SlController`     |
 * | route `so.rpt.arrptbccn01063038` | route `api.v1.so.rpt.arrptbccn01063038` |
 * | Cùng gọi `Queries\So\Rpt\Arrptbccn01SlQuery`                             |
 *
 * ## 2 menu (1 DLL)
 *
 * | Menu | Route | SP |
 * |---|---|---|
 * | `06.30.14` | `so.rpt.arrptbccn01063014` | `asARRptBCCN01` (task 008) |
 * | `06.30.38` | `so.rpt.arrptbccn01063038` | `asARRptBCCN01SL` (task 370) |
 *
 * Controller base dùng SP `asARRptBCCN01SL`. Alias `Arrptbccn01063038Controller`
 * extends base.
 *
 * ## 4 tham số BẮT BUỘC (giống web)
 *
 * Web validate `pNgay1`, `pNgay2`, `pTk`, `pMa_kh` là `required`. API giữ đúng →
 * thiếu trả **422**.
 *
 * ## Trả cột động (`rows` + `columns`)
 *
 * Endpoint:
 * - GET /api/v1/so/rpt/arrptbccn01sl?ngay1=&ngay2=&tk=&ma_kh=
 */
class Arrptbccn01SlController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/so/rpt/arrptbccn01sl
     */
    public function index(Request $request, Arrptbccn01SlQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'ngay1'    => ['required', 'date'],
            'ngay2'    => ['required', 'date', 'after_or_equal:ngay1'],
            'tk'       => ['required', 'string', 'max:20'],
            'ma_kh'    => ['required', 'string', 'max:20'],
            'ma_nt'    => ['nullable', 'string', 'max:3'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
        ]);

        $page    = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Arrptbccn01SlResource::collection($paged)->resolve($request),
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
