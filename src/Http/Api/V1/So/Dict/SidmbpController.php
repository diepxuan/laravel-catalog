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

use Diepxuan\Catalog\Http\Resources\V1\So\Dict\SidmbpResource;
use Diepxuan\Catalog\Queries\So\Dict\SidmbpQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục BỘ PHẬN — **READ-ONLY**, đối xứng 1-1 với web `So\Dict\Sidmbp`.
 *
 * | Web                     | API                                |
 * |-------------------------|------------------------------------|
 * | `So\Dict\Sidmbp`        | `Api\V1\So\Dict\SidmbpController`  |
 * | route `so.dict.sidmbp`  | route `api.v1.so.dict.sidmbp`      |
 * | uri `/simba/so/dict/sidmbp` | uri `/api/v1/so/dict/sidmbp`   |
 * | Cùng gọi `Queries\So\Dict\SidmbpQuery`                                |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web component chỉ hiển thị bảng (không có nút thêm/sửa/xoá). API đối xứng
 * 1-1 nên chỉ đọc. SP `asSIIns/Upd/DelDMBP` có tồn tại nhưng wrapper ghi còn
 * lỗi (`AsSIUpdDMBP`/`AsSIDelDMBP` thiếu `pRet` output) — nếu cần ghi, làm
 * task riêng kèm sửa wrapper.
 *
 * ## 1 bảng — 3 menu — 3 route
 *
 * `So` (menu `06.90.35`), `Po` (`10.90.11`), `Gl` (`90.10.23`) dùng chung bảng
 * `SiDmBp` — 3 controller cùng logic, chỉ khác route.
 *
 * Endpoint (2):
 * - GET /api/v1/so/dict/sidmbp          danh sách (`?search=`)
 * - GET /api/v1/so/dict/sidmbp/{ma_bp}  chi tiết
 */
class SidmbpController
{
    /**
     * GET /api/v1/{mod}/dict/sidmbp
     */
    public function index(Request $request, SidmbpQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SidmbpResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/{mod}/dict/sidmbp/{ma_bp}
     */
    public function show(string $maBp, SidmbpQuery $query): JsonResponse|SidmbpResource
    {
        $row = $query->findByCode($maBp);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy bộ phận '{$maBp}'.",
            ], 404);
        }

        return new SidmbpResource($row);
    }

    /**
     * POST /api/v1/so/dict/sidmbp — tạo bộ phận (task 536).
     */
    public function store(Request $request, SidmbpQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo '{$result['ma_bp']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo bộ phận '{$result['ma_bp']}'."], 201);
    }

    /**
     * PUT /api/v1/so/dict/sidmbp/{ma_bp} — cập nhật (task 536).
     */
    public function update(Request $request, string $maBp, SidmbpQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->update($maBp, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_bp']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật bộ phận '{$result['ma_bp']}'."]);
    }

    /**
     * DELETE /api/v1/so/dict/sidmbp/{ma_bp} — xoá (task 536).
     */
    public function destroy(string $maBp, Request $request, SidmbpQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maBp, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá bộ phận '{$maBp}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_bp'  => ['required', 'string', 'max:20'],
            'ten_bp' => ['required', 'string', 'max:255'],
            'ksd'    => ['nullable', 'boolean'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);
    }
}
