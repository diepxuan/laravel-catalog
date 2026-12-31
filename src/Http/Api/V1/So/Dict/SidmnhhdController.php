<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\So\Dict;

use Diepxuan\Catalog\Http\Resources\V1\So\Dict\SidmnhhdResource;
use Diepxuan\Catalog\Queries\So\Dict\SidmnhhdQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục NHÓM HỢP ĐỒNG — **READ-ONLY**, đối xứng 1-1 với web
 * `So\Dict\Sidmnhhd`.
 *
 * | Web                     | API                                  |
 * |-------------------------|--------------------------------------|
 * | `So\Dict\Sidmnhhd`      | `Api\V1\So\Dict\SidmnhhdController`  |
 * | route `so.dict.sidmnhhd`| route `api.v1.so.dict.sidmnhhd`      |
 * | Cùng gọi `Queries\So\Dict\SidmnhhdQuery`                               |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web component chỉ hiển thị bảng (không có nút thêm/sửa/xoá). API đối xứng
 * 1-1 nên chỉ đọc.
 *
 * ## 1 bảng — 3 menu — 3 route
 *
 * `So` (06.90.31), `Po` (10.90.07), `IN` (14.90.25) dùng chung bảng `SiDmNhHd`.
 * 3 controller cùng logic, chỉ khác route.
 *
 * ## Dữ liệu thật
 *
 * **4 dòng** (cty 002): `B001`, `B002`, `M001`, `M002` (task 084 verify).
 *
 * Endpoint (2):
 * - GET /api/v1/so/dict/sidmnhhd          danh sách (`?search=`)
 * - GET /api/v1/so/dict/sidmnhhd/{ma_nhhd}  chi tiết
 */
class SidmnhhdController
{
    /**
     * GET /api/v1/{mod}/dict/sidmnhhd
     */
    public function index(Request $request, SidmnhhdQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SidmnhhdResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/{mod}/dict/sidmnhhd/{ma_nhhd}
     */
    public function show(string $maNhhd, Request $request, SidmnhhdQuery $query): JsonResponse|SidmnhhdResource
    {
        $maCty = $request->query('ma_cty');
        $row   = $query->findByCode($maNhhd, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy nhóm hợp đồng '{$maNhhd}'.",
            ], 404);
        }

        return new SidmnhhdResource($row);
    }

    /**
     * POST /api/v1/{so,po,in}/dict/sidmnhhd — tạo nhóm hợp đồng (task 540).
     */
    public function store(Request $request, SidmnhhdQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ma_nhhd'  => ['required', 'string', 'max:20'],
            'ten_nhhd' => ['required', 'string', 'max:255'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo '{$result['ma_nhhd']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo nhóm hợp đồng '{$result['ma_nhhd']}'."], 201);
    }

    /**
     * PUT /api/v1/{so,po,in}/dict/sidmnhhd/{ma_nhhd} — cập nhật (task 540).
     */
    public function update(Request $request, string $maNhhd, SidmnhhdQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ten_nhhd' => ['required', 'string', 'max:255'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->update($maNhhd, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_nhhd']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật nhóm hợp đồng '{$result['ma_nhhd']}'."]);
    }

    /**
     * DELETE /api/v1/{so,po,in}/dict/sidmnhhd/{ma_nhhd} — xoá (task 540).
     */
    public function destroy(string $maNhhd, Request $request, SidmnhhdQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maNhhd, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá nhóm hợp đồng '{$maNhhd}'."]);
    }
}
