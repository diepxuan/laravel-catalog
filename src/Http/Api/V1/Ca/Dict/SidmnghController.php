<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Dict\SidmnghResource;
use Diepxuan\Catalog\Queries\Ca\Dict\SidmnghQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục NGÂN HÀNG — **READ-ONLY**, đối xứng 1-1 với web `Ca\Dict\Sidmngh`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Ca\Dict\Sidmngh`        | `Api\V1\Ca\Dict\SidmnghController`   |
 * | route `ca.dict.sidmngh`  | route `api.v1.ca.dict.sidmngh`       |
 * | uri `/simba/ca/dict/sidmngh` | uri `/api/v1/ca/dict/sidmngh`    |
 * | Cùng gọi `Queries\Ca\Dict\SidmnghQuery`                              |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web component chỉ hiển thị bảng (không có nút thêm/sửa/xoá). API đối xứng
 * 1-1 nên chỉ đọc.
 *
 * Endpoint:
 * - GET /api/v1/ca/dict/sidmngh           danh sách (`?search=`)
 * - GET /api/v1/ca/dict/sidmngh/{ma_ngh}  chi tiết
 */
class SidmnghController
{
    /**
     * GET /api/v1/ca/dict/sidmngh
     */
    public function index(Request $request, SidmnghQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SidmnghResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/ca/dict/sidmngh/{ma_ngh}
     */
    public function show(string $maNgh, SidmnghQuery $query): JsonResponse|SidmnghResource
    {
        $row = $query->findByCode($maNgh);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy ngân hàng '{$maNgh}'.",
            ], 404);
        }

        return new SidmnghResource($row);
    }

    /**
     * POST /api/v1/ca/dict/sidmngh — tạo ngân hàng (task 539).
     */
    public function store(Request $request, SidmnghQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo '{$result['ma_ngh']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo ngân hàng '{$result['ma_ngh']}'."], 201);
    }

    /**
     * PUT /api/v1/ca/dict/sidmngh/{ma_ngh} — cập nhật (task 539).
     */
    public function update(Request $request, string $maNgh, SidmnghQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->update($maNgh, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_ngh']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật ngân hàng '{$result['ma_ngh']}'."]);
    }

    /**
     * DELETE /api/v1/ca/dict/sidmngh/{ma_ngh} — xoá (task 539).
     */
    public function destroy(string $maNgh, Request $request, SidmnghQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maNgh, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá ngân hàng '{$maNgh}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_ngh'  => ['required', 'string', 'max:20'],
            'ten_ngh' => ['required', 'string', 'max:255'],
            'ghi_chu' => ['nullable', 'string', 'max:255'],
            'ksd'     => ['nullable', 'boolean'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ]);
    }
}
