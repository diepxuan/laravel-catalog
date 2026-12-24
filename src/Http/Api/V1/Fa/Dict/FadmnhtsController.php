<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Dict\FadmnhtsResource;
use Diepxuan\Catalog\Queries\Fa\Dict\FadmnhtsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API danh mục FA `Fadmnhts` — **READ-ONLY**, đối xứng 1-1 với web `Fa\Dict\Fadmnhts`.
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Endpoint:
 * - GET /api/v1/fa/dict/fadmnhts   danh sách
 */
final class FadmnhtsController
{
    /**
     * GET /api/v1/fa/dict/fadmnhts
     */
    public function index(Request $request, FadmnhtsQuery $query): JsonResponse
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
            'data'    => FadmnhtsResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total' => $rows->count(),
            ],
        ]);
    }

    /**
     * GET /api/v1/fa/dict/fadmnhts/{ma_nhts}
     */
    public function show(string $ma_nhts, Request $request, FadmnhtsQuery $query): JsonResponse|FadmnhtsResource
    {
        $maCty = $request->query('ma_cty');

        $rows = $query->list(['search' => $ma_nhts], \is_string($maCty) ? $maCty : null);
        $row = null;
        foreach ($rows as $item) {
            $v = is_array($item) ? ($item['ma_nhts'] ?? null) : ($item->ma_nhts ?? null);
            if (null !== $v && trim((string) $v) === $ma_nhts) { $row = $item; break; }
        }

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy nhóm tài sản '$ma_nhts'."], 404);
        }

        return new FadmnhtsResource($row);
    }
}
