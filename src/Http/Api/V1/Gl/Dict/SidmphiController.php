<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Dict\SidmphiResource;
use Diepxuan\Catalog\Queries\Gl\Dict\SidmphiQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục KHOẢN MỤC PHÍ — **READ-ONLY**, đối xứng 1-1 với web
 * `Gl\Dict\Sidmphi`.
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `Gl\Dict\Sidmphi`          | `Api\V1\Gl\Dict\SidmphiController`   |
 * | route `gl.dict.sidmphi`    | route `api.v1.gl.dict.sidmphi`       |
 * | uri `/simba/gl/dict/sidmphi` | uri `/api/v1/gl/dict/sidmphi`      |
 * | Cùng gọi `Queries\Gl\Dict\SidmphiQuery`                               |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web không có nút thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## 2 menu dùng chung bảng
 *
 * | Menu | Route |
 * |---|---|
 * | `17.90.04` | `gl.dict.sidmphi179004` |
 * | `90.10.20` | `gl.dict.sidmphi901020` |
 *
 * Endpoint:
 * - GET /api/v1/gl/dict/sidmphi           danh sách (`?search=`)
 * - GET /api/v1/gl/dict/sidmphi/{ma_phi}  chi tiết
 */
class SidmphiController
{
    /**
     * GET /api/v1/{mod}/dict/sidmphi
     */
    public function index(Request $request, SidmphiQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SidmphiResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/{mod}/dict/sidmphi/{ma_phi}
     */
    public function show(string $maPhi, SidmphiQuery $query): JsonResponse|SidmphiResource
    {
        $row = $query->findByCode($maPhi);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy khoản mục phí '{$maPhi}'.",
            ], 404);
        }

        return new SidmphiResource($row);
    }

    /**
     * POST /api/v1/gl/dict/sidmphi — tạo khoản mục phí (task 541).
     */
    public function store(Request $request, SidmphiQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo '{$result['ma_phi']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo khoản mục phí '{$result['ma_phi']}'."], 201);
    }

    /**
     * PUT /api/v1/gl/dict/sidmphi/{ma_phi} — cập nhật (task 541).
     */
    public function update(Request $request, string $maPhi, SidmphiQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->update($maPhi, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_phi']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật '{$result['ma_phi']}'."]);
    }

    /**
     * DELETE /api/v1/gl/dict/sidmphi/{ma_phi} — xoá (task 541).
     */
    public function destroy(string $maPhi, Request $request, SidmphiQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maPhi, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá khoản mục phí '{$maPhi}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_phi'  => ['required', 'string', 'max:20'],
            'ten_phi' => ['required', 'string', 'max:255'],
            'ksd'     => ['nullable', 'boolean'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ]);
    }
}
