<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Vch\FadmtsResource;
use Diepxuan\Catalog\Queries\Fa\Vch\FadmtsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API SỔ TÀI SẢN CỐ ĐỊNH — **READ-ONLY**, đối xứng 1-1 với web `Fa\Vch\Fadmts`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Fa\Vch\Fadmts`          | `Api\V1\Fa\Vch\FadmtsController`     |
 * | route `fa.vch.fadmts`    | route `api.v1.fa.vch.fadmts`         |
 * | uri `/simba/fa/vch/fadmts` | uri `/api/v1/fa/vch/fadmts`        |
 * | Cùng gọi `Queries\Fa\Vch\FadmtsQuery`                                |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web chỉ hiển thị bảng + filter `pMa_ts` (không nút thêm/sửa/xoá). API đối
 * xứng 1-1 nên chỉ đọc.
 *
 * ## ⚠️ DỮ LIỆU CHỈ CÓ Ở CÔNG TY 002
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **0** |
 * | 002 | **1** (TS001) |
 *
 * App cần gửi `X-Company-Id: 002` để thấy dữ liệu.
 *
 * Endpoint:
 * - GET /api/v1/fa/vch/fadmts          danh sách (`?search=`)
 * - GET /api/v1/fa/vch/fadmts/{ma_ts}  chi tiết
 */
final class FadmtsController
{
    /**
     * GET /api/v1/fa/vch/fadmts
     */
    public function index(Request $request, FadmtsQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return FadmtsResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/fa/vch/fadmts/{ma_ts}
     */
    public function show(string $maTs, Request $request, FadmtsQuery $query): JsonResponse|FadmtsResource
    {
        $maCty = $request->query('ma_cty');

        $row = $query->findByCode(
            $maTs,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy tài sản cố định '{$maTs}'.",
            ], 404);
        }

        return new FadmtsResource($row);
    }
}
