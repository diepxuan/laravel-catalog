<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Dict;

use Diepxuan\Catalog\Http\Resources\V1\So\Dict\SodmnvkdResource;
use Diepxuan\Catalog\Queries\So\Dict\SodmnvkdQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục **NHÂN VIÊN KINH DOANH** `SoDmNvkd` — **READ-ONLY**, đối xứng
 * 1-1 với web `So\Dict\Sodmnvkd` (menu `06.90.38`).
 *
 * | Web                     | API                                  |
 * |-------------------------|--------------------------------------|
 * | `So\Dict\Sodmnvkd`      | `Api\V1\So\Dict\SodmnvkdController`   |
 * | route `so.dict.sodmnvkd` | route `api.v1.so.dict.sodmnvkd`      |
 * | Cùng gọi `Queries\So\Dict\SodmnvkdQuery`                              |
 *
 * ## Dữ liệu thật
 *
 * `asSOGetDMNVKD` (pMa_cty, pMa_nvkd, pStruct='0') → **11 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Endpoint:
 * - GET /api/v1/so/dict/sodmnvkd          danh sách (`?search=`)
 * - GET /api/v1/so/dict/sodmnvkd/{ma_nvkd} chi tiết
 */
class SodmnvkdController
{
    /**
     * GET /api/v1/so/dict/sodmnvkd
     */
    public function index(Request $request, SodmnvkdQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SodmnvkdResource::collection(
            $query->list(
                ['search' => $validated['search'] ?? null],
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/so/dict/sodmnvkd/{ma_nvkd}
     */
    public function show(string $maNvkd, Request $request, SodmnvkdQuery $query): JsonResponse|SodmnvkdResource
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->list(['search' => $maNvkd], \is_string($maCty) ? $maCty : null);

        $row = null;
        foreach ($rows as $item) {
            $v = is_array($item) ? ($item['ma_nvkd'] ?? null) : ($item->ma_nvkd ?? null);
            if (null !== $v && trim((string) $v) === $maNvkd) { $row = $item; break; }
        }

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy nhân viên kinh doanh '{$maNvkd}'."], 404);
        }

        return new SodmnvkdResource($row);
    }

    /**
     * POST /api/v1/so/dict/sodmnvkd — tạo nhân viên KD (task 555).
     */
    public function store(Request $request, SodmnvkdQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ma_nvkd'  => ['required', 'string', 'max:20'],
            'ten_nvkd' => ['required', 'string', 'max:255'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo '{$result['ma_nvkd']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo '{$result['ma_nvkd']}'."], 201);
    }

    /**
     * PUT /api/v1/so/dict/sodmnvkd/{ma_nvkd} — cập nhật (task 555).
     */
    public function update(Request $request, string $maNvkd, SodmnvkdQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ten_nvkd' => ['required', 'string', 'max:255'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->update($maNvkd, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_nvkd']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật '{$result['ma_nvkd']}'."]);
    }

    /**
     * DELETE /api/v1/so/dict/sodmnvkd/{ma_nvkd} — xoá (task 555).
     */
    public function destroy(string $maNvkd, Request $request, SodmnvkdQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maNvkd, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá '{$maNvkd}'."]);
    }
}
