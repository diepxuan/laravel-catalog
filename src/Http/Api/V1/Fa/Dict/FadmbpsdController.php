<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Dict\FadmbpsdResource;
use Diepxuan\Catalog\Queries\Fa\Dict\FadmbpsdQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API danh mục FA `Fadmbpsd` — **READ-ONLY**, đối xứng 1-1 với web `Fa\Dict\Fadmbpsd`.
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Endpoint:
 * - GET /api/v1/fa/dict/fadmbpsd   danh sách
 */
final class FadmbpsdController
{
    /**
     * GET /api/v1/fa/dict/fadmbpsd
     */
    public function index(Request $request, FadmbpsdQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list(
            ['search' => $validated['search'] ?? null],
            $validated['ma_cty'] ?? null,
        );

        return response()->json([
            'data'    => FadmbpsdResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total' => $rows->count(),
            ],
        ]);
    }

    /**
     * GET /api/v1/fa/dict/fadmbpsd/{ma_bpsd}
     */
    public function show(string $ma_bpsd, Request $request, FadmbpsdQuery $query): JsonResponse|FadmbpsdResource
    {
        $maCty = $request->query('ma_cty');

        $rows = $query->list(['search' => $ma_bpsd], \is_string($maCty) ? $maCty : null);
        $row = null;
        foreach ($rows as $item) {
            $v = is_array($item) ? ($item['ma_bpsd'] ?? null) : ($item->ma_bpsd ?? null);
            if (null !== $v && trim((string) $v) === $ma_bpsd) { $row = $item; break; }
        }

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy bộ phận sử dụng '$ma_bpsd'."], 404);
        }

        return new FadmbpsdResource($row);
    }
}
