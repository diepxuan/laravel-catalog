<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Dict;

use Diepxuan\Catalog\Http\Resources\V1\So\Dict\SodmtsResource;
use Diepxuan\Catalog\Queries\So\Dict\SodmtsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục **THUẾ SUẤT** `SoDmTs` — **READ-ONLY**, đối xứng 1-1 với web
 * `So\Dict\Sodmts` (menu `06.90.50`).
 *
 * | Web                  | API                                  |
 * |----------------------|--------------------------------------|
 * | `So\Dict\Sodmts`     | `Api\V1\So\Dict\SodmtsController`     |
 * | route `so.dict.sodmts` | route `api.v1.so.dict.sodmts`       |
 * | Cùng gọi `Queries\So\Dict\SodmtsQuery`                                 |
 *
 * ## Dữ liệu thật
 *
 * `asSOGetDMTS` (pMa_cty, pMa_thue, pStruct='0') → **5 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Endpoint:
 * - GET /api/v1/so/dict/sodmts          danh sách (`?search=`)
 * - GET /api/v1/so/dict/sodmts/{ma_thue} chi tiết
 */
final class SodmtsController
{
    /**
     * GET /api/v1/so/dict/sodmts
     */
    public function index(Request $request, SodmtsQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SodmtsResource::collection(
            $query->list(
                ['search' => $validated['search'] ?? null],
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/so/dict/sodmts/{ma_thue}
     */
    public function show(string $maThue, Request $request, SodmtsQuery $query): JsonResponse|SodmtsResource
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->list(['search' => $maThue], \is_string($maCty) ? $maCty : null);

        $row = null;
        foreach ($rows as $item) {
            $v = is_array($item) ? ($item['ma_thue'] ?? null) : ($item->ma_thue ?? null);
            if (null !== $v && trim((string) $v) === $maThue) { $row = $item; break; }
        }

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy thuế suất '{$maThue}'."], 404);
        }

        return new SodmtsResource($row);
    }
}
