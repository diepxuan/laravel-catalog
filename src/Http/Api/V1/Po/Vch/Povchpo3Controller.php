<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\Povchpo3DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\Povchpo3Resource;
use Diepxuan\Catalog\Queries\Po\Vch\Povchpo3Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API **HOÁ ĐƠN MUA HÀNG NHẬP KHẨU** `POVchPO3` — **READ-ONLY**, đối xứng 1-1
 * với web `Po\Vch\Povchpo3` (menu `10.10.17`).
 *
 * | Web                       | API                                   |
 * |---------------------------|---------------------------------------|
 * | `Po\Vch\Povchpo3`         | `Api\V1\Po\Vch\Povchpo3Controller`    |
 * | route `po.vch.povchpo7`   | route `api.v1.po.vch.povchpo7`        |
 * | Cùng gọi `Queries\Po\Vch\Povchpo3Query`                                 |
 *
 * ## ⚠️ Cùng bảng `PoPh3`/`PoCt3` — khác `ma_ct = 'PO7'`
 *
 * `Povchpo3` là alias `extends Povchpo3` với `MA_CT='PO7'` (web sửa
 * `self::MA_CT` → `static::MA_CT`). SP `asPOFilt3` lọc `ma_ct='PO7'` →
 * **2 dòng** (cty 001, kỳ 2021–2022).
 *
 * ## Master-detail — 3 endpoint
 *
 * | Method | Endpoint | Nội dung |
 * |---|---|---|
 * | GET | `/api/v1/po/vch/povchpo7` | danh sách header (2 dòng) |
 * | GET | `/api/v1/po/vch/povchpo7/{stt_rec}` | header chi tiết |
 * | GET | `/api/v1/po/vch/povchpo7/{stt_rec}/details` | dòng chi tiết |
 *
 * ## ⚠️ `asPOFilt3` nhận SQL WHERE fragment — KHÔNG truyền thô
 *
 * Query dựng WHERE qua `AsPOFilt3::keyPh()` (escape quote).
 */
class Povchpo3Controller
{
    /** Sub-resource: sinh route `GET .../{id}/details` tự động. */
    public const SUB_RESOURCES = [
        'details' => 'details',
    ];

    /**
     * GET /api/v1/po/vch/povchpo7
     */
    public function index(Request $request, Povchpo3Query $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'ma_kh'  => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return Povchpo3Resource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_kh'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/po/vch/povchpo7/{stt_rec}
     */
    public function show(string $sttRec, Request $request, Povchpo3Query $query): JsonResponse|Povchpo3Resource
    {
        $maCty = $request->query('ma_cty');

        $row = $query->findBySttRec(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy hoá đơn mua hàng trong nước '{$sttRec}'.",
            ], 404);
        }

        return new Povchpo3Resource($row);
    }

    /**
     * GET /api/v1/po/vch/povchpo7/{stt_rec}/details
     */
    public function details(string $sttRec, Request $request, Povchpo3Query $query): AnonymousResourceCollection
    {
        $maCty = $request->query('ma_cty');

        return Povchpo3DetailResource::collection(
            $query->details(
                $sttRec,
                \is_string($maCty) ? $maCty : null,
            )
        );
    }
}
