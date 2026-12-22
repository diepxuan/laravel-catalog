<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\In\Dict;

use Diepxuan\Catalog\Http\Resources\V1\In\Dict\IndmnhvtResource;
use Diepxuan\Catalog\Queries\In\Dict\IndmnhvtQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

/**
 * API danh mục NHÓM VẬT TƯ (phân cấp) — đối xứng 1-1 với web `In\Dict\Indmnhvt`.
 *
 * | Web                       | API                                 |
 * |---------------------------|-------------------------------------|
 * | `In\Dict\Indmnhvt`        | `Api\V1\In\Dict\IndmnhvtController` |
 * | route `in.dict.indmnhvt`  | route `api.v1.in.dict.indmnhvt`     |
 * | uri `/simba/in/dict/indmnhvt` | uri `/api/v1/in/dict/indmnhvt`  |
 * | Cùng gọi `Queries\In\Dict\IndmnhvtQuery`                              |
 *
 * Khoá chính: `ma_cty` + `ma_nhvt`.
 *
 * Endpoint:
 * - GET    /api/v1/in/dict/indmnhvt           danh sách (?search=)
 * - POST   /api/v1/in/dict/indmnhvt           tạo mới
 * - GET    /api/v1/in/dict/indmnhvt/{ma_nhvt} chi tiết
 * - PUT    /api/v1/in/dict/indmnhvt/{ma_nhvt} cập nhật
 * - DELETE /api/v1/in/dict/indmnhvt/{ma_nhvt} xoá
 */
final class IndmnhvtController
{
    /**
     * GET /api/v1/in/dict/indmnhvt
     */
    public function index(Request $request, IndmnhvtQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:8'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return IndmnhvtResource::collection(
            $query->list(
                $validated['search'] ?? null,
                null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/in/dict/indmnhvt/{ma_nhvt}
     */
    public function show(string $maNhvt, IndmnhvtQuery $query): JsonResponse|IndmnhvtResource
    {
        $row = $query->findByCode($maNhvt);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy nhóm vật tư '{$maNhvt}'.",
            ], 404);
        }

        return new IndmnhvtResource($row);
    }

    /**
     * POST /api/v1/in/dict/indmnhvt
     */
    public function store(Request $request, IndmnhvtQuery $query): JsonResponse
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
                'message' => "Không thể tạo nhóm vật tư '{$result['ma_nhvt']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['ma_nhvt'], $data['ma_cty'] ?? null);

        return (new IndmnhvtResource($row))->response()->setStatusCode(201);
    }

    /**
     * PUT /api/v1/in/dict/indmnhvt/{ma_nhvt}
     */
    public function update(Request $request, string $maNhvt, IndmnhvtQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, false);

        try {
            $result = $query->update(
                $maNhvt,
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể cập nhật nhóm vật tư '{$result['ma_nhvt']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['ma_nhvt'], $data['ma_cty'] ?? null);

        return (new IndmnhvtResource($row))->response();
    }

    /**
     * DELETE /api/v1/in/dict/indmnhvt/{ma_nhvt}
     */
    public function destroy(string $maNhvt, IndmnhvtQuery $query): JsonResponse
    {
        try {
            $query->delete($maNhvt);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá nhóm vật tư '{$maNhvt}'."]);
    }

    /**
     * Validate payload tạo/sửa.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'ten_nhvt' => ['nullable', 'string', 'max:50'],
            'cap'      => ['nullable', 'integer', 'min:1', 'max:99'],
            'stt_nhom' => ['nullable', 'string', 'max:18'],
            'nhom_me'  => ['nullable', 'string', 'max:8'],
            'cong_sl'  => ['nullable', 'boolean'],

            'tk_vt'   => ['nullable', 'string', 'max:20'],
            'tk_dt'   => ['nullable', 'string', 'max:20'],
            'tk_dtnb' => ['nullable', 'string', 'max:20'],
            'tk_gv'   => ['nullable', 'string', 'max:20'],
            'tk_tl'   => ['nullable', 'string', 'max:20'],
            'tk_ck'   => ['nullable', 'string', 'max:20'],

            'ksd'    => ['nullable', 'boolean'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ];

        if ($isCreate) {
            $rules['ma_nhvt'] = ['required', 'string', 'max:8'];
        }

        return $request->validate($rules);
    }
}
