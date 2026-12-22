<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Dict\SidmphiResource;
use Diepxuan\Catalog\Queries\Gl\Dict\SidmphiQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục KHOẢN MỤC PHÍ — **READ-ONLY**, đối xứng 1-1 với web
 * `Gl\Dict\Sidmphi`.
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `Gl\Dict\Sidmphi`          | `Api\V1\Gl\Dict\SidmphiController`   |
 * | route `gl.dict.sidmphi`    | route `api.v1.gl.dict.sidmphi`       |
 * | uri `/simba/gl/dict/sidmphi` | uri `/api/v1/gl/dict/sidmphi`      |
 * | Cùng gọi `Queries\Gl\Dict\SidmphiQuery`                               |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web không có nút thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## 2 menu dùng chung bảng
 *
 * | Menu | Route |
 * |---|---|
 * | `17.90.04` | `gl.dict.sidmphi179004` |
 * | `90.10.20` | `gl.dict.sidmphi901020` |
 *
 * Endpoint:
 * - GET /api/v1/gl/dict/sidmphi           danh sách (`?search=`)
 * - GET /api/v1/gl/dict/sidmphi/{ma_phi}  chi tiết
 */
class SidmphiController
{
    /**
     * GET /api/v1/{mod}/dict/sidmphi
     */
    public function index(Request $request, SidmphiQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SidmphiResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/{mod}/dict/sidmphi/{ma_phi}
     */
    public function show(string $maPhi, SidmphiQuery $query): JsonResponse|SidmphiResource
    {
        $row = $query->findByCode($maPhi);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy khoản mục phí '{$maPhi}'.",
            ], 404);
        }

        return new SidmphiResource($row);
    }
}
