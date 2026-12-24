<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Dict;

use Diepxuan\Catalog\Http\Resources\V1\In\Dict\IndmloResource;
use Diepxuan\Catalog\Queries\In\Dict\IndmloQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục **LÔ HÀNG** `InDmLo` — **READ-ONLY**, đối xứng 1-1 với web
 * `In\Dict\Indmlo` (menu `14.90.20`).
 *
 * | Web                  | API                                  |
 * |----------------------|--------------------------------------|
 * | `In\Dict\Indmlo`     | `Api\V1\In\Dict\IndmloController`     |
 * | route `in.dict.indmlo` | route `api.v1.in.dict.indmlo`       |
 * | Cùng gọi `Queries\In\Dict\IndmloQuery`                                 |
 *
 * ## Dữ liệu thật
 *
 * `asINGetDMLO` (pMa_cty, pMa_lo, pStruct='0') → **4 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Endpoint:
 * - GET /api/v1/in/dict/indmlo          danh sách (`?search=`)
 * - GET /api/v1/in/dict/indmlo/{ma_lo}  chi tiết
 */
final class IndmloController
{
    /**
     * GET /api/v1/in/dict/indmlo
     */
    public function index(Request $request, IndmloQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return IndmloResource::collection(
            $query->list(
                ['search' => $validated['search'] ?? null],
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/in/dict/indmlo/{ma_lo}
     */
    public function show(string $maLo, Request $request, IndmloQuery $query): JsonResponse|IndmloResource
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->list(['search' => $maLo], \is_string($maCty) ? $maCty : null);

        $row = null;
        foreach ($rows as $item) {
            $v = is_array($item) ? ($item['ma_lo'] ?? null) : ($item->ma_lo ?? null);
            if (null !== $v && trim((string) $v) === $maLo) { $row = $item; break; }
        }

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy lô hàng '{$maLo}'."], 404);
        }

        return new IndmloResource($row);
    }
}
