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
class FadmbpsdController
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

    /**
     * POST /api/v1/fa/dict/fadmbpsd — tạo bộ phận SD (task 571).
     */
    public function store(Request $request, FadmbpsdQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ma_bpsd'  => ['required', 'string', 'max:20'],
            'ten_bpsd' => ['required', 'string', 'max:255'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo '{$result['ma_bpsd']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo '{$result['ma_bpsd']}'."], 201);
    }

    /**
     * PUT /api/v1/fa/dict/fadmbpsd/{ma_bpsd} — cập nhật (task 571).
     */
    public function update(Request $request, string $ma_bpsd, FadmbpsdQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ten_bpsd' => ['required', 'string', 'max:255'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->update($ma_bpsd, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_bpsd']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật '{$result['ma_bpsd']}'."]);
    }

    /**
     * DELETE /api/v1/fa/dict/fadmbpsd/{ma_bpsd} — xoá (task 571).
     */
    public function destroy(string $ma_bpsd, Request $request, FadmbpsdQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($ma_bpsd, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá '{$ma_bpsd}'."]);
    }
}
