<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Co\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Co\Dict\CodmpbResource;
use Diepxuan\Catalog\Queries\Co\Dict\CodmpbQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục BÚT TOÁN PHÂN BỔ TỰ ĐỘNG — **READ-ONLY**, đối xứng 1-1 với web
 * `Co\Dict\Codmpb`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Co\Dict\Codmpb`         | `Api\V1\Co\Dict\CodmpbController`    |
 * | route `co.dict.codmpb`   | route `api.v1.co.dict.codmpb`        |
 * | uri `/simba/co/dict/codmpb` | uri `/api/v1/co/dict/codmpb`      |
 * | Cùng gọi `Queries\Co\Dict\CodmpbQuery`                               |
 *
 * ## ⚠️ PHÂN BIỆT: Codmpb (bút toán) ≠ Copb (phân bổ chi phí)
 *
 * `Codmpb` = **danh mục bút toán** phân bổ (`CoDmPb`), menu `18.90.20`.
 * `Copb`   = **phân bổ chi phí** tự động, menu `18.10.05` — task 468.
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * View `co/dict/codmpb.blade.php` chỉ có 2 ô lọc, không nút thêm/sửa/xoá.
 *
 * ## ⚠️ DỮ LIỆU CHỈ CÓ Ở CÔNG TY 002
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **0** |
 * | 002 | **2** |
 *
 * Endpoint:
 * - GET /api/v1/co/dict/codmpb         danh sách (`?module_id=`)
 * - GET /api/v1/co/dict/codmpb/{id}    chi tiết
 */
class CodmpbController
{
    /**
     * GET /api/v1/co/dict/codmpb
     */
    public function index(Request $request, CodmpbQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'module_id' => ['nullable', 'string', 'max:10'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);

        return CodmpbResource::collection(
            $query->list(
                $validated['module_id'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/co/dict/codmpb/{id}
     */
    public function show(string $id, Request $request, CodmpbQuery $query): JsonResponse|CodmpbResource
    {
        $moduleId = $request->query('module_id');

        $row = $query->findById(
            $id,
            \is_string($moduleId) ? $moduleId : null,
            \is_string($request->query('ma_cty')) ? $request->query('ma_cty') : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy bút toán phân bổ id '{$id}'.",
            ], 404);
        }

        return new CodmpbResource($row);
    }

    /**
     * POST /api/v1/co/dict/codmpb — tạo bút toán phân bổ (task 581).
     */
    public function store(Request $request, CodmpbQuery $query): JsonResponse
    {
        $data = $request->validate([
            'stt'       => ['nullable', 'integer', 'min:0'],
            'ten_bt'    => ['required', 'string', 'max:255'],
            'tk_pb'     => ['required', 'string', 'max:20'],
            'so_ct'     => ['nullable', 'string', 'max:50'],
            'ksd'       => ['nullable', 'boolean'],
            'theospct'  => ['nullable', 'boolean'],
            'theobp'    => ['nullable', 'boolean'],
            'theotkdu'  => ['nullable', 'boolean'],
            'module_id' => ['nullable', 'string', 'max:10'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => 'Không thể tạo bút toán phân bổ.', 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => 'Đã tạo bút toán phân bổ.'], 201);
    }

    /**
     * PUT /api/v1/co/dict/codmpb/{id} — cập nhật (task 581).
     */
    public function update(Request $request, string $id, CodmpbQuery $query): JsonResponse
    {
        $data = $request->validate([
            'stt'       => ['nullable', 'integer', 'min:0'],
            'ten_bt'    => ['required', 'string', 'max:255'],
            'tk_pb'     => ['required', 'string', 'max:20'],
            'so_ct'     => ['nullable', 'string', 'max:50'],
            'ksd'       => ['nullable', 'boolean'],
            'theospct'  => ['nullable', 'boolean'],
            'theobp'    => ['nullable', 'boolean'],
            'theotkdu'  => ['nullable', 'boolean'],
            'module_id' => ['nullable', 'string', 'max:10'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->update($id, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật bút toán id '{$id}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật bút toán id '{$id}'."]);
    }

    /**
     * DELETE /api/v1/co/dict/codmpb/{id} — xoá (task 581).
     */
    public function destroy(string $id, Request $request, CodmpbQuery $query): JsonResponse
    {
        $moduleId = $request->query('module_id');
        $maCty = $request->query('ma_cty');
        $module = \is_string($moduleId) ? $moduleId : null;
        $cty = \is_string($maCty) ? $maCty : null;

        // SP xoá cần kèm tk_pb + ma_ct; lấy từ bản ghi hiện có.
        $row = $query->findById($id, $module, $cty);
        $tkPb = $row ? (string) ($row->tk_pb ?? $row->Tk_pb ?? '') : '';

        try {
            $query->delete($id, $tkPb, $module, $cty);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá bút toán id '{$id}'."]);
    }
}
