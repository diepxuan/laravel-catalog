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

use Diepxuan\Catalog\Http\Resources\V1\Ca\Dict\SidmntResource;
use Diepxuan\Catalog\Queries\Ca\Dict\SidmntQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục NGOẠI TỆ — **READ-ONLY**, đối xứng 1-1 với web `Ca\Dict\Sidmnt`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Ca\Dict\Sidmnt`         | `Api\V1\Ca\Dict\SidmntController`    |
 * | route `ca.dict.sidmnt`   | route `api.v1.ca.dict.sidmnt`        |
 * | uri `/simba/ca/dict/sidmnt` | uri `/api/v1/ca/dict/sidmnt`      |
 * | Cùng gọi `Queries\Ca\Dict\SidmntQuery`                               |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web component chỉ hiển thị bảng (không có nút thêm/sửa/xoá). API đối xứng
 * 1-1 nên chỉ đọc.
 *
 * Endpoint:
 * - GET /api/v1/ca/dict/sidmnt          danh sách (`?search=`)
 * - GET /api/v1/ca/dict/sidmnt/{ma_nt}  chi tiết
 */
class SidmntController
{
    /**
     * GET /api/v1/ca/dict/sidmnt
     */
    public function index(Request $request, SidmntQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:3'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SidmntResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/ca/dict/sidmnt/{ma_nt}
     */
    public function show(string $maNt, SidmntQuery $query): JsonResponse|SidmntResource
    {
        $row = $query->findByCode($maNt);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy ngoại tệ '{$maNt}'.",
            ], 404);
        }

        return new SidmntResource($row);
    }

    /**
     * POST /api/v1/ca/dict/sidmnt — tạo ngoại tệ (task 537).
     */
    public function store(Request $request, SidmntQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo '{$result['ma_nt']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo ngoại tệ '{$result['ma_nt']}'."], 201);
    }

    /**
     * PUT /api/v1/ca/dict/sidmnt/{ma_nt} — cập nhật (task 537).
     */
    public function update(Request $request, string $maNt, SidmntQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->update($maNt, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_nt']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật ngoại tệ '{$result['ma_nt']}'."]);
    }

    /**
     * DELETE /api/v1/ca/dict/sidmnt/{ma_nt} — xoá (task 537).
     */
    public function destroy(string $maNt, Request $request, SidmntQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maNt, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá ngoại tệ '{$maNt}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_nt'  => ['required', 'string', 'max:10'],
            'ten_nt' => ['required', 'string', 'max:255'],
            'ksd'    => ['nullable', 'boolean'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);
    }
}
