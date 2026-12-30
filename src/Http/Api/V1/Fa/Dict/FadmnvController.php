<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Dict\FadmnvResource;
use Diepxuan\Catalog\Queries\Fa\Dict\FadmnvQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục **NGUỒN VỐN** `FaDmNv` — **READ-ONLY**, đối xứng 1-1 với web
 * `Fa\Dict\Fadmnv` (menu `20.90.02`).
 *
 * | Web                  | API                                  |
 * |----------------------|--------------------------------------|
 * | `Fa\Dict\Fadmnv`     | `Api\V1\Fa\Dict\FadmnvController`     |
 * | route `fa.dict.fadmnv` | route `api.v1.fa.dict.fadmnv`       |
 * | Cùng gọi `Queries\Fa\Dict\FadmnvQuery`                                 |
 *
 * ## Dữ liệu thật
 *
 * `asFAGetDMNV` (pMa_cty, pMa_nv, pStruct='0') → **4 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Endpoint:
 * - GET /api/v1/fa/dict/fadmnv         danh sách (`?search=`)
 * - GET /api/v1/fa/dict/fadmnv/{ma_nv} chi tiết
 */
class FadmnvController
{
    /**
     * GET /api/v1/fa/dict/fadmnv
     */
    public function index(Request $request, FadmnvQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return FadmnvResource::collection(
            $query->list(
                ['search' => $validated['search'] ?? null],
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/fa/dict/fadmnv/{ma_nv}
     */
    public function show(string $maNv, Request $request, FadmnvQuery $query): JsonResponse|FadmnvResource
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->list(['search' => $maNv], \is_string($maCty) ? $maCty : null);

        $row = null;
        foreach ($rows as $item) {
            $v = is_array($item) ? ($item['ma_nv'] ?? null) : ($item->ma_nv ?? null);
            if (null !== $v && trim((string) $v) === $maNv) { $row = $item; break; }
        }

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy nguồn vốn '{$maNv}'."], 404);
        }

        return new FadmnvResource($row);
    }

    /**
     * PUT /api/v1/fa/dict/fadmnv/{ma_nv} — cập nhật (edit-only, task 575).
     */
    public function update(Request $request, string $maNv, FadmnvQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ten_nv' => ['required', 'string', 'max:255'],
            'ksd'    => ['nullable', 'boolean'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->update($maNv, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_nv']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật '{$result['ma_nv']}'."]);
    }
}
