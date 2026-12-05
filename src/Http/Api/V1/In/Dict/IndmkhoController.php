<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Http\Api\V1\In\Dict;

use Diepxuan\Catalog\Http\Resources\V1\In\Dict\IndmkhoResource;
use Diepxuan\Catalog\Queries\In\Dict\IndmkhoQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục kho hàng — ĐỐI XỨNG 1-1 với màn web `In\Dict\Indmkho`.
 *
 * | Web                                  | API                                        |
 * |--------------------------------------|--------------------------------------------|
 * | `In\Dict\Indmkho` (component)        | `Api\V1\In\Dict\IndmkhoController`         |
 * | route `in.dict.indmkho`              | route `api.v1.in.dict.indmkho`             |
 * | uri `/simba/in/dict/indmkho`         | uri `/api/v1/in/dict/indmkho`              |
 * | Cùng gọi `Queries\In\Dict\IndmkhoQuery`  | Cùng gọi `Queries\In\Dict\IndmkhoQuery`        |
 *
 * Controller MỎNG có chủ đích: validate → Query → Resource.
 * KHÔNG chứa nghiệp vụ — nghiệp vụ nằm trong `IndmkhoQuery` để web và app dùng
 * chung, không lệch nhau.
 */
final class IndmkhoController
{
    /**
     * GET /api/v1/in/dict/indmkho
     */
    public function index(Request $request, IndmkhoQuery $query): AnonymousResourceCollection
    {
        // `ma_cty`: mã công ty, cột NVARCHAR(3) -> max:3, giữ nguyên chuỗi để
        // không mất leading zero ('001'). Không bắt buộc trên query string vì
        // user đã đăng nhập có session công ty; client chỉ truyền khi cần đổi.
        $validated = $request->validate([
            'ma_cty' => ['nullable', 'string', 'max:3'],
            'ma_kho' => ['nullable', 'string', 'max:20'],
        ]);

        return IndmkhoResource::collection(
            $query->list(
                $validated['ma_cty'] ?? null,
                $validated['ma_kho'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/in/dict/indmkho/{ma_kho}
     */
    public function show(Request $request, string $maKho, IndmkhoQuery $query): JsonResponse|IndmkhoResource
    {
        $request->validate([
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $row = $query->findByCode($maKho, $request->query('ma_cty'));

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy kho '{$maKho}'.",
            ], 404);
        }

        return new IndmkhoResource($row);
    }
}
