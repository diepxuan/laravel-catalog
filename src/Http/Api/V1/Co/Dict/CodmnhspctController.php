<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Co\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Co\Dict\CodmnhspctResource;
use Diepxuan\Catalog\Queries\Co\Dict\CodmnhspctQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API NHÓM CÔNG TRÌNH `CoDmNhspct` — CRUD đối xứng web `Co\Dict\Codmnhspct` (task 560).
 *
 * Endpoint:
 * - GET    /api/v1/co/dict/codmnhspct
 * - POST   /api/v1/co/dict/codmnhspct
 * - GET    /api/v1/co/dict/codmnhspct/{ma_nhspct}
 * - PUT    /api/v1/co/dict/codmnhspct/{ma_nhspct}
 * - DELETE /api/v1/co/dict/codmnhspct/{ma_nhspct}
 */
class CodmnhspctController
{
    public function index(Request $request, CodmnhspctQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_nhspct' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => CodmnhspctResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $maNhspct, Request $request, CodmnhspctQuery $query): JsonResponse|CodmnhspctResource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->findByCode($maNhspct, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy nhóm công trình '{$maNhspct}'."], 404);
        }

        return new CodmnhspctResource($row);
    }

    public function store(Request $request, CodmnhspctQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ma_nhspct' => ['required', 'string', 'max:20'],
            'ten_nhspct' => ['required', 'string', 'max:255'],
            'cap'       => ['nullable', 'integer', 'min:0'],
            'stt_nhom'  => ['nullable', 'string', 'max:20'],
            'nhom_me'   => ['nullable', 'string', 'max:20'],
            'ghi_chu'   => ['nullable', 'string', 'max:500'],
            'cong_sl'   => ['nullable', 'boolean'],
            'ksd'       => ['nullable', 'boolean'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo '{$result['ma_nhspct']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo '{$result['ma_nhspct']}'."], 201);
    }

    public function update(Request $request, string $maNhspct, CodmnhspctQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ten_nhspct' => ['required', 'string', 'max:255'],
            'cap'       => ['nullable', 'integer', 'min:0'],
            'stt_nhom'  => ['nullable', 'string', 'max:20'],
            'nhom_me'   => ['nullable', 'string', 'max:20'],
            'ghi_chu'   => ['nullable', 'string', 'max:500'],
            'cong_sl'   => ['nullable', 'boolean'],
            'ksd'       => ['nullable', 'boolean'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->update($maNhspct, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_nhspct']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật '{$result['ma_nhspct']}'."]);
    }

    public function destroy(string $maNhspct, Request $request, CodmnhspctQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maNhspct, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá '{$maNhspct}'."]);
    }
}
