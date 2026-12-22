<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Dict\SidmnghResource;
use Diepxuan\Catalog\Queries\Ca\Dict\SidmnghQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục NGÂN HÀNG — **READ-ONLY**, đối xứng 1-1 với web `Ca\Dict\Sidmngh`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Ca\Dict\Sidmngh`        | `Api\V1\Ca\Dict\SidmnghController`   |
 * | route `ca.dict.sidmngh`  | route `api.v1.ca.dict.sidmngh`       |
 * | uri `/simba/ca/dict/sidmngh` | uri `/api/v1/ca/dict/sidmngh`    |
 * | Cùng gọi `Queries\Ca\Dict\SidmnghQuery`                              |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web component chỉ hiển thị bảng (không có nút thêm/sửa/xoá). API đối xứng
 * 1-1 nên chỉ đọc.
 *
 * Endpoint:
 * - GET /api/v1/ca/dict/sidmngh           danh sách (`?search=`)
 * - GET /api/v1/ca/dict/sidmngh/{ma_ngh}  chi tiết
 */
final class SidmnghController
{
    /**
     * GET /api/v1/ca/dict/sidmngh
     */
    public function index(Request $request, SidmnghQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SidmnghResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/ca/dict/sidmngh/{ma_ngh}
     */
    public function show(string $maNgh, SidmnghQuery $query): JsonResponse|SidmnghResource
    {
        $row = $query->findByCode($maNgh);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy ngân hàng '{$maNgh}'.",
            ], 404);
        }

        return new SidmnghResource($row);
    }
}
