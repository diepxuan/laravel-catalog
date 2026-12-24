<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Vch\Glvchgl1DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Gl\Vch\Glvchgl1Resource;
use Diepxuan\Catalog\Queries\Gl\Vch\Glvchgl1Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API PHIẾU KẾ TOÁN — **READ-ONLY**, đối xứng 1-1 với web `Gl\Vch\Glvchgl1`.
 *
 * | Web                       | API                                  |
 * |---------------------------|--------------------------------------|
 * | `Gl\Vch\Glvchgl1`         | `Api\V1\Gl\Vch\Glvchgl1Controller`   |
 * | route `gl.vch.glvchgl1`   | route `api.v1.gl.vch.glvchgl1`       |
 * | uri `/simba/gl/vch/glvchgl1` | uri `/api/v1/gl/vch/glvchgl1`     |
 * | Cùng gọi `Queries\Gl\Vch\Glvchgl1Query`                              |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web chỉ hiển thị danh sách + chọn một phiếu để xem chi tiết (`selectVoucher`),
 * không có nút thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## Master-detail — 3 endpoint
 *
 * | Method | Endpoint | Nội dung |
 * |---|---|---|
 * | GET | `/api/v1/gl/vch/glvchgl1` | danh sách header (`?search=`) |
 * | GET | `/api/v1/gl/vch/glvchgl1/{stt_rec}` | header chi tiết |
 * | GET | `/api/v1/gl/vch/glvchgl1/{stt_rec}/details` | các dòng chi tiết |
 *
 * ## ⚠️ `asGLFilt1` nhận SQL WHERE fragment — KHÔNG truyền thô
 *
 * Query tự dựng WHERE từ hằng + `search` đã escape quote (giống web). Xem
 * `Glvchgl1Query` để biết chi tiết an toàn.
 */
final class Glvchgl1Controller
{
    /**
     * Sub-resource: sinh route `GET .../{id}/details` tự động.
     *
     * @var array<string, string>
     */
    public const SUB_RESOURCES = [
        'details' => 'details',
    ];

    /**
     * GET /api/v1/gl/vch/glvchgl1
     */
    public function index(Request $request, Glvchgl1Query $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return Glvchgl1Resource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/gl/vch/glvchgl1/{stt_rec}
     */
    public function show(string $sttRec, Request $request, Glvchgl1Query $query): JsonResponse|Glvchgl1Resource
    {
        $maCty = $request->query('ma_cty');

        $row = $query->findBySttRec(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy phiếu kế toán '{$sttRec}'.",
            ], 404);
        }

        return new Glvchgl1Resource($row);
    }

    /**
     * GET /api/v1/gl/vch/glvchgl1/{stt_rec}/details
     */
    public function details(string $sttRec, Request $request, Glvchgl1Query $query): AnonymousResourceCollection
    {
        $maCty = $request->query('ma_cty');

        return Glvchgl1DetailResource::collection(
            $query->details(
                $sttRec,
                \is_string($maCty) ? $maCty : null,
            )
        );
    }
}
