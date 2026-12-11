<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Http\Api\V1\So\Dict;

use Diepxuan\Catalog\Http\Resources\V1\So\Dict\ArdmnhkhResource;
use Diepxuan\Catalog\Queries\So\Dict\ArdmnhkhQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

/**
 * API danh mục NHÓM KHÁCH HÀNG — đối xứng 1-1 với web `So\Dict\Ardmnhkh`.
 *
 * | Web                          | API                                  |
 * |------------------------------|--------------------------------------|
 * | `So\Dict\Ardmnhkh`           | `Api\V1\So\Dict\ArdmnhkhController`  |
 * | route `so.dict.ardmnhkh`     | route `api.v1.so.dict.ardmnhkh`      |
 * | uri `/simba/so/dict/ardmnhkh` | uri `/api/v1/so/dict/ardmnhkh`      |
 * | Cùng gọi `Queries\So\Dict\ArdmnhkhQuery`                               |
 *
 * Khoá chính: `ma_cty` + `ma_nhkh` (2 cột).
 *
 * Endpoint:
 * - GET    /api/v1/so/dict/ardmnhkh            danh sách (?search=)
 * - POST   /api/v1/so/dict/ardmnhkh            tạo mới
 * - GET    /api/v1/so/dict/ardmnhkh/{ma_nhkh}  chi tiết
 * - PUT    /api/v1/so/dict/ardmnhkh/{ma_nhkh}  cập nhật
 * - DELETE /api/v1/so/dict/ardmnhkh/{ma_nhkh}  xoá
 */
final class ArdmnhkhController
{
    /**
     * GET /api/v1/so/dict/ardmnhkh
     */
    public function index(Request $request, ArdmnhkhQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:8'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return ArdmnhkhResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/so/dict/ardmnhkh/{ma_nhkh}
     */
    public function show(string $maNhkh, ArdmnhkhQuery $query): JsonResponse|ArdmnhkhResource
    {
        $row = $query->findByCode($maNhkh);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy nhóm khách hàng '{$maNhkh}'.",
            ], 404);
        }

        return new ArdmnhkhResource($row);
    }

    /**
     * POST /api/v1/so/dict/ardmnhkh
     */
    public function store(Request $request, ArdmnhkhQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, true);

        try {
            $result = $query->create(
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể tạo nhóm khách hàng '{$result['ma_nhkh']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['ma_nhkh'], $data['ma_cty'] ?? null);

        return (new ArdmnhkhResource($row))->response()->setStatusCode(201);
    }

    /**
     * PUT /api/v1/so/dict/ardmnhkh/{ma_nhkh}
     */
    public function update(Request $request, string $maNhkh, ArdmnhkhQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, false);

        try {
            $result = $query->update(
                $maNhkh,
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể cập nhật nhóm khách hàng '{$result['ma_nhkh']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['ma_nhkh'], $data['ma_cty'] ?? null);

        return (new ArdmnhkhResource($row))->response();
    }

    /**
     * DELETE /api/v1/so/dict/ardmnhkh/{ma_nhkh}
     */
    public function destroy(string $maNhkh, ArdmnhkhQuery $query): JsonResponse
    {
        try {
            $query->delete($maNhkh);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá nhóm khách hàng '{$maNhkh}'."]);
    }

    /**
     * Validate payload tạo/sửa.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'ten_nhkh' => ['nullable', 'string', 'max:50'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ];

        if ($isCreate) {
            $rules['ma_nhkh'] = ['required', 'string', 'max:8'];
        }

        return $request->validate($rules);
    }
}
