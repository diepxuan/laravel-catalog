<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Dict;

use Diepxuan\Catalog\Http\Resources\V1\So\Dict\SodmhtttResource;
use Diepxuan\Catalog\Queries\So\Dict\SodmhtttQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục **HÌNH THỨC THANH TOÁN** `SiDmHttt` — **READ-ONLY**, đối xứng
 * 1-1 với web `So\Dict\Sodmhttt` (menu `06.90.05`).
 *
 * | Web                     | API                                  |
 * |-------------------------|--------------------------------------|
 * | `So\Dict\Sodmhttt`      | `Api\V1\So\Dict\SodmhtttController`   |
 * | route `so.dict.sodmhttt` | route `api.v1.so.dict.sodmhttt`      |
 * | Cùng gọi `Queries\So\Dict\SodmhtttQuery`                              |
 *
 * ## Dùng chung bảng — phân biệt `pModuleid`
 *
 * | Module | Menu | `pModuleid` | Số dòng |
 * |---|---|---|---:|
 * | SO | `06.90.05` | `'SO'` | **7** |
 * | PO | `10.90.02` | `'PO'` | **6** (xem alias `podmhttt`) |
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Endpoint:
 * - GET /api/v1/so/dict/sodmhttt          danh sách (`?search=`)
 * - GET /api/v1/so/dict/sodmhttt/{ma_httt} chi tiết
 */
class SodmhtttController
{
    /**
     * GET /api/v1/so/dict/sodmhttt
     */
    public function index(Request $request, SodmhtttQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SodmhtttResource::collection(
            $query->list(
                ['search' => $validated['search'] ?? null],
                $validated['ma_cty'] ?? null,
                $this->moduleId(),
            )
        );
    }

    /**
     * GET /api/v1/so/dict/sodmhttt/{ma_httt}
     */
    public function show(string $maHttt, Request $request, SodmhtttQuery $query): JsonResponse|SodmhtttResource
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->list(['search' => $maHttt], \is_string($maCty) ? $maCty : null, $this->moduleId());

        $row = null;
        foreach ($rows as $item) {
            $v = is_array($item) ? ($item['ma_httt'] ?? null) : ($item->ma_httt ?? null);
            if (null !== $v && trim((string) $v) === $maHttt) { $row = $item; break; }
        }

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy hình thức thanh toán '{$maHttt}'."], 404);
        }

        return new SodmhtttResource($row);
    }

    /**
     * Module id lọc — override ở alias PO.
     */
    protected function moduleId(): string
    {
        return 'SO';
    }
}
