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
class FadmnhtsController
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

    /**
     * POST /api/v1/fa/dict/fadmnhts — tạo nhóm TS (task 576).
     */
    public function store(Request $request, FadmnhtsQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ma_nhts'  => ['required', 'string', 'max:20'],
            'loai_nh'  => ['required', 'string', 'max:20'],
            'ten_nhts' => ['required', 'string', 'max:255'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo '{$result['ma_nhts']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo '{$result['ma_nhts']}'."], 201);
    }

    /**
     * PUT /api/v1/fa/dict/fadmnhts/{ma_nhts} — cập nhật (task 576).
     */
    public function update(Request $request, string $ma_nhts, FadmnhtsQuery $query): JsonResponse
    {
        $data = $request->validate([
            'loai_nh'  => ['required', 'string', 'max:20'],
            'ten_nhts' => ['required', 'string', 'max:255'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->update($ma_nhts, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_nhts']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật '{$result['ma_nhts']}'."]);
    }

    /**
     * DELETE /api/v1/fa/dict/fadmnhts/{ma_nhts} — xoá (task 576).
     */
    public function destroy(string $ma_nhts, Request $request, FadmnhtsQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');
        $cty = \is_string($maCty) ? $maCty : null;

        // SP xoá cần kèm loai_nh; lấy từ bản ghi hiện có.
        $loaiNh = '';
        foreach ($query->list(['search' => $ma_nhts], $cty) as $row) {
            $code = is_array($row) ? ($row['ma_nhts'] ?? '') : ($row->ma_nhts ?? '');
            if (trim((string) $code) === $ma_nhts) {
                $loaiNh = (string) (is_array($row) ? ($row['loai_nh'] ?? '') : ($row->loai_nh ?? ''));
                break;
            }
        }

        try {
            $query->delete($ma_nhts, $loaiNh, $cty);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá '{$ma_nhts}'."]);
    }
}
