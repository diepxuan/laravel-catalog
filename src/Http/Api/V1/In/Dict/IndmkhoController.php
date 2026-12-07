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
        // Ngữ cảnh công ty lấy từ header `X-Company-Id` (middleware
        // ResolveApiContext) hoặc session. Query param `ma_cty` chỉ giữ để
        // tương thích ngược — ưu tiên header.
        $validated = $request->validate([
            'ma_kho' => ['nullable', 'string', 'max:20'],
        ]);

        return IndmkhoResource::collection(
            $query->list(
                null,   // null = RequestContext quyết định (header/session)
                $validated['ma_kho'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/in/dict/indmkho/{ma_kho}
     */
    public function show(Request $request, string $maKho, IndmkhoQuery $query): JsonResponse|IndmkhoResource
    {
        $row = $query->findByCode($maKho);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy kho '{$maKho}'.",
            ], 404);
        }

        return new IndmkhoResource($row);
    }
}
