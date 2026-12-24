<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\In\Rpt\Inrptctvt01Resource;
use Diepxuan\Catalog\Queries\In\Rpt\Inrptctvt01Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO **CHI TIẾT VẬT TƯ 01** `INRptCTVT01` — **READ-ONLY**, đối xứng
 * 1-1 với web `In\Rpt\Inrptctvt01` (2 menu: Thẻ kho 14.20.02, Sổ chi tiết vật tư 14.20.29).
 *
 * | Web                     | API                                      |
 * |-------------------------|------------------------------------------|
 * | `In\Rpt\Inrptctvt01`    | `Api\V1\In\Rpt\Inrptctvt01Controller`     |
 * | route `in.rpt.inrptctvt01142002` | route `api.v1.in.rpt.inrptctvt01142002` |
 * | Cùng gọi `Queries\In\Rpt\Inrptctvt01Query`                                 |
 *
 * ## ⚠️ `ma_vt` + `ma_kho` BẮT BUỘC (dấu `=` — không LIKE)
 *
 * SP definition: `WHERE ... a.ma_vt = @pMa_vt AND a.ma_kho = @pMa_kho ...`
 * → để trống một trong hai = **0 dòng**.
 *
 * ## 10 tham số SP
 *
 * `ngay1`, `ngay2`, `ma_vt`, `ma_kho`, `ma_vitri`, `mau_bc` (`01`/`02`),
 * `dvt`, `tk_vt`, `ma_nt`, `ma_cty`.
 *
 * ## Dữ liệu thật
 *
 * Browser thật **360 dòng** (CUNHN16 + KKCN, kỳ 2026). Bảng `InCt` 1.778.486 dòng.
 *
 * Endpoint:
 * - GET /api/v1/in/rpt/inrptctvt01?ma_vt=&ma_kho=&ngay1=&ngay2=
 */
class Inrptctvt01Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/in/rpt/inrptctvt01
     */
    public function index(Request $request, Inrptctvt01Query $query): JsonResponse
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
            'data'    => Inrptctvt01Resource::collection($paged)->resolve($request),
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
