<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Rpt\Farptbcts06Resource;
use Diepxuan\Catalog\Queries\Fa\Rpt\Farptbcts06Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO TĂNG GIẢM TSCĐ — **READ-ONLY**, đối xứng 1-1 với web
 * `Fa\Rpt\Farptbcts06` (extends `AbstractReport`).
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `Fa\Rpt\Farptbcts06`       | `Api\V1\Fa\Rpt\Farptbcts06Controller`|
 * | route `fa.rpt.farptbcts06` | route `api.v1.fa.rpt.farptbcts06`     |
 * | uri `/simba/fa/rpt/farptbcts06` | uri `/api/v1/fa/rpt/farptbcts06` |
 * | Cùng gọi `Queries\Fa\Rpt\Farptbcts06Query`                           |
 *
 * ## ⚠️ SP TRẢ 2 RESULT SET — rowset đầu 0 CỘT
 *
 * `asFARptBCTS06` trả 2 result set (rowset đầu temporary table `#Kq` 0 cột).
 * Query dùng `callWithDataSets()` (PDO rowset loop) — cùng đường với web.
 *
 * ## 6 THAM SỐ
 *
 * | Query | SP | Ý nghĩa |
 * |---|---|---|
 * | `?ngay_dk=` | `pNgay_Dk` | ngày đầu kỳ |
 * | `?ngay_ck=` | `pNgay_Ck` | ngày cuối kỳ |
 * | `?ma_bpsd=` | `pMa_bpsd` | mã bộ phận sử dụng |
 * | `?ma_phi=` | `pMa_phi` | mã khoản mục phí |
 * | `?ma_spct=` | `pMa_spct` | mã sản phẩm/công trình |
 *
 * ## Dữ liệu thật
 *
 * **cty 001 = 0 dòng**, **cty 002 = 2 dòng** (kỳ 2026).
 *
 * ## Trả cột động (`rows` + `columns`)
 *
 * Giống nhóm Rpt — Response có `columns` để client dựng bảng.
 *
 * Endpoint:
 * - GET /api/v1/fa/rpt/farptbcts06           danh sách (6 tham số lọc)
 */
final class Farptbcts06Controller
{
    /**
     * GET /api/v1/fa/rpt/farptbcts06
     */
    public function index(Request $request, Farptbcts06Query $query): JsonResponse
    {
        $validated = $request->validate([
            'ngay_dk' => ['nullable', 'date'],
            'ngay_ck' => ['nullable', 'date'],
            'ma_bpsd' => ['nullable', 'string', 'max:20'],
            'ma_phi'  => ['nullable', 'string', 'max:20'],
            'ma_spct' => ['nullable', 'string', 'max:20'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list(
            $validated['ngay_dk'] ?? null,
            $validated['ngay_ck'] ?? null,
            $validated['ma_bpsd'] ?? null,
            $validated['ma_phi'] ?? null,
            $validated['ma_spct'] ?? null,
            $validated['ma_cty'] ?? null,
        );

        return response()->json([
            'data'    => Farptbcts06Resource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total' => $rows->count(),
            ],
        ]);
    }
}
