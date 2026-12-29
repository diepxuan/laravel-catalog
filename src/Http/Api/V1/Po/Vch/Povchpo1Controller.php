<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\Povchpo1DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\Povchpo1Resource;
use Diepxuan\Catalog\Queries\Po\Vch\Povchpo1Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API **ĐƠN ĐẶT HÀNG MUA** `POVchPO1` — **READ-ONLY**, đối xứng 1-1 với web
 * `Po\Vch\Povchpo1` (menu `10.10.05`).
 *
 * | Web                    | API                                  |
 * |------------------------|--------------------------------------|
 * | `Po\Vch\Povchpo1`      | `Api\V1\Po\Vch\Povchpo1Controller`    |
 * | route `po.vch.povchpo1` | route `api.v1.po.vch.povchpo1`       |
 * | Cùng gọi `Queries\Po\Vch\Povchpo1Query`                               |
 *
 * ## ⚠️ SP `asPOGetPH1` NÉM LỖI — đọc bảng `POPH1`/`POCT1` trực tiếp
 *
 * SP báo `The active result for the query contains no fields` (cùng bug task
 * 127) → web đọc trực tiếp bảng `POPH1` (1 dòng) + `POCT1` (2 dòng chi tiết).
 *
 * ## Tìm kiếm nâng cao (Task 593)
 *
 * 13 tiêu chí: `ngay_ct1/2`, `so_ct1/2`, `so_tien1/2`, `ma_kh`, `nguoi_gd`,
 * `dien_giai`, `ma_kho`, `ma_vt`, `ma_hd`, `ma_bp`, `ma_phi`, `ma_spct`, `so_pdn`.
 * 7 tiêu chí chi tiết lọc qua `whereExists` trên `POCT1` (giống web).
 *
 * ## Master-detail — 3 endpoint
 *
 * | Method | Endpoint | Nội dung |
 * |---|---|---|
 * | GET | `/api/v1/po/vch/povchpo1` | danh sách header (1 dòng) |
 * | GET | `/api/v1/po/vch/povchpo1/{stt_rec}` | header chi tiết |
 * | GET | `/api/v1/po/vch/povchpo1/{stt_rec}/details` | dòng chi tiết (2 dòng) |
 */
class Povchpo1Controller
{
    /** Sub-resource: sinh route `GET .../{id}/details` tự động. */
    public const SUB_RESOURCES = [
        'details' => 'details',
    ];

    /**
     * GET /api/v1/po/vch/povchpo1
     */
    public function index(Request $request, Povchpo1Query $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search'     => ['nullable', 'string', 'max:100'],
            'ma_cty'     => ['nullable', 'string', 'max:3'],
            // Task 593 — 13 tiêu chí tìm kiếm nâng cao (frmPOVchPO1Find).
            'ngay_ct1'   => ['nullable', 'date'],
            'ngay_ct2'   => ['nullable', 'date', 'after_or_equal:ngay_ct1'],
            'so_ct1'     => ['nullable', 'string', 'max:20'],
            'so_ct2'     => ['nullable', 'string', 'max:20'],
            'so_tien1'   => ['nullable', 'numeric'],
            'so_tien2'   => ['nullable', 'numeric'],
            'ma_kh'      => ['nullable', 'string', 'max:20'],
            'nguoi_gd'   => ['nullable', 'string', 'max:50'],
            'dien_giai'  => ['nullable', 'string', 'max:255'],
            'ma_kho'     => ['nullable', 'string', 'max:20'],
            'ma_vt'      => ['nullable', 'string', 'max:20'],
            'ma_hd'      => ['nullable', 'string', 'max:20'],
            'ma_bp'      => ['nullable', 'string', 'max:20'],
            'ma_phi'     => ['nullable', 'string', 'max:20'],
            'ma_spct'    => ['nullable', 'string', 'max:20'],
            'so_pdn'     => ['nullable', 'string', 'max:20'],
        ]);

        return Povchpo1Resource::collection(
            $query->list($validated, $validated['ma_cty'] ?? null)
        );
    }

    /**
     * GET /api/v1/po/vch/povchpo1/{stt_rec}
     */
    public function show(string $sttRec, Request $request, Povchpo1Query $query): JsonResponse|Povchpo1Resource
    {
        $maCty = $request->query('ma_cty');

        $row = $query->findBySttRec(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy đơn đặt hàng mua '{$sttRec}'.",
            ], 404);
        }

        return new Povchpo1Resource($row);
    }

    /**
     * GET /api/v1/po/vch/povchpo1/{stt_rec}/details
     */
    public function details(string $sttRec, Request $request, Povchpo1Query $query): AnonymousResourceCollection
    {
        $maCty = $request->query('ma_cty');

        return Povchpo1DetailResource::collection(
            $query->details(
                $sttRec,
                \is_string($maCty) ? $maCty : null,
            )
        );
    }
}
