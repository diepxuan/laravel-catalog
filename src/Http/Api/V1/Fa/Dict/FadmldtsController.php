<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Dict\FadmldtsResource;
use Diepxuan\Catalog\Queries\Fa\Dict\FadmldtsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục LÝ DO TĂNG GIẢM TÀI SẢN — **READ-ONLY**, đối xứng 1-1 với web
 * `Fa\Dict\Fadmldts`.
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `Fa\Dict\Fadmldts`         | `Api\V1\Fa\Dict\FadmldtsController`  |
 * | route `fa.dict.fadmldts`   | route `api.v1.fa.dict.fadmldts`      |
 * | uri `/simba/fa/dict/fadmldts` | uri `/api/v1/fa/dict/fadmldts`    |
 * | Cùng gọi `Queries\Fa\Dict\FadmldtsQuery`                             |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * View `fa/dict/fadmldts.blade.php` chỉ có ô lọc `search`, không nút
 * thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## ⚠️ LỆCH TÊN: web `Fadmldts` ↔ SP/bảng thật `DMLDTG`
 *
 * DLL/bảng/SP thật là **`FADMLDTG`** (`FaDmLdtg`, `asFaGetDMLDTG`), không phải
 * `DMLDTS`. Task doc 242 ghi `DMLDTS` (sai). Query gọi SP đúng tên
 * `asFaGetDMLDTG`.
 *
 * ## ⚠️ DỮ LIỆU CHỈ CÓ Ở CÔNG TY 002
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **0** |
 * | 002 | **7** |
 *
 * App cần gửi `X-Company-Id: 002`.
 *
 * Endpoint:
 * - GET /api/v1/fa/dict/fadmldts           danh sách (`?search=`)
 * - GET /api/v1/fa/dict/fadmldts/{ma_ldtg} chi tiết
 */
class FadmldtsController
{
    /**
     * GET /api/v1/fa/dict/fadmldts
     */
    public function index(Request $request, FadmldtsQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:4'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return FadmldtsResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/fa/dict/fadmldts/{ma_ldtg}
     */
    public function show(string $maLdtg, FadmldtsQuery $query): JsonResponse|FadmldtsResource
    {
        $row = $query->findByCode($maLdtg);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy lý do tăng giảm '{$maLdtg}'.",
            ], 404);
        }

        return new FadmldtsResource($row);
    }

    /**
     * POST /api/v1/fa/dict/fadmldts — tạo lý do tăng/giảm (task 577).
     */
    public function store(Request $request, FadmldtsQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ma_ldtg'  => ['required', 'string', 'max:20'],
            'ten_ldtg' => ['required', 'string', 'max:255'],
            'tg'       => ['nullable', 'string', 'max:20'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo '{$result['ma_ldtg']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo '{$result['ma_ldtg']}'."], 201);
    }

    /**
     * PUT /api/v1/fa/dict/fadmldts/{ma_ldtg} — cập nhật (task 577).
     */
    public function update(Request $request, string $maLdtg, FadmldtsQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ten_ldtg' => ['required', 'string', 'max:255'],
            'tg'       => ['nullable', 'string', 'max:20'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->update($maLdtg, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_ldtg']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật '{$result['ma_ldtg']}'."]);
    }

    /**
     * DELETE /api/v1/fa/dict/fadmldts/{ma_ldtg} — xoá (task 577).
     */
    public function destroy(string $maLdtg, Request $request, FadmldtsQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maLdtg, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá '{$maLdtg}'."]);
    }
}
