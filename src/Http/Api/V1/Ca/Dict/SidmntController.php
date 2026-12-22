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

use Diepxuan\Catalog\Http\Resources\V1\Ca\Dict\SidmntResource;
use Diepxuan\Catalog\Queries\Ca\Dict\SidmntQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục NGOẠI TỆ — **READ-ONLY**, đối xứng 1-1 với web `Ca\Dict\Sidmnt`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Ca\Dict\Sidmnt`         | `Api\V1\Ca\Dict\SidmntController`    |
 * | route `ca.dict.sidmnt`   | route `api.v1.ca.dict.sidmnt`        |
 * | uri `/simba/ca/dict/sidmnt` | uri `/api/v1/ca/dict/sidmnt`      |
 * | Cùng gọi `Queries\Ca\Dict\SidmntQuery`                               |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web component chỉ hiển thị bảng (không có nút thêm/sửa/xoá). API đối xứng
 * 1-1 nên chỉ đọc.
 *
 * Endpoint:
 * - GET /api/v1/ca/dict/sidmnt          danh sách (`?search=`)
 * - GET /api/v1/ca/dict/sidmnt/{ma_nt}  chi tiết
 */
final class SidmntController
{
    /**
     * GET /api/v1/ca/dict/sidmnt
     */
    public function index(Request $request, SidmntQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:3'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SidmntResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/ca/dict/sidmnt/{ma_nt}
     */
    public function show(string $maNt, SidmntQuery $query): JsonResponse|SidmntResource
    {
        $row = $query->findByCode($maNt);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy ngoại tệ '{$maNt}'.",
            ], 404);
        }

        return new SidmntResource($row);
    }
}
