<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Http\Api\V1\Po\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Po\Dict\PodmcpResource;
use Diepxuan\Catalog\Queries\Po\Dict\PodmcpQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

/**
 * API danh mục CHI PHÍ MUA HÀNG — đối xứng 1-1 với web `Po\Dict\Podmcp`.
 *
 * | Web                       | API                                |
 * |---------------------------|------------------------------------|
 * | `Po\Dict\Podmcp`          | `Api\V1\Po\Dict\PodmcpController`  |
 * | route `po.dict.podmcp`    | route `api.v1.po.dict.podmcp`      |
 * | uri `/simba/po/dict/podmcp` | uri `/api/v1/po/dict/podmcp`     |
 * | Cùng gọi `Queries\Po\Dict\PodmcpQuery`                              |
 *
 * Khoá chính: `ma_cty` + `ma_cp`.
 *
 * Endpoint:
 * - GET    /api/v1/po/dict/podmcp            danh sách (?search=)
 * - POST   /api/v1/po/dict/podmcp            tạo mới
 * - GET    /api/v1/po/dict/podmcp/{ma_cp}    chi tiết
 * - PUT    /api/v1/po/dict/podmcp/{ma_cp}    cập nhật
 * - DELETE /api/v1/po/dict/podmcp/{ma_cp}    xoá
 */
final class PodmcpController
{
    /**
     * GET /api/v1/po/dict/podmcp
     */
    public function index(Request $request, PodmcpQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return PodmcpResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/po/dict/podmcp/{ma_cp}
     */
    public function show(string $maCp, PodmcpQuery $query): JsonResponse|PodmcpResource
    {
        $row = $query->findByCode($maCp);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy chi phí '{$maCp}'.",
            ], 404);
        }

        return new PodmcpResource($row);
    }

    /**
     * POST /api/v1/po/dict/podmcp
     */
    public function store(Request $request, PodmcpQuery $query): JsonResponse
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
                'message' => "Không thể tạo chi phí '{$result['ma_cp']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['ma_cp'], $data['ma_cty'] ?? null);

        return (new PodmcpResource($row))->response()->setStatusCode(201);
    }

    /**
     * PUT /api/v1/po/dict/podmcp/{ma_cp}
     */
    public function update(Request $request, string $maCp, PodmcpQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, false);

        try {
            $result = $query->update(
                $maCp,
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể cập nhật chi phí '{$result['ma_cp']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['ma_cp'], $data['ma_cty'] ?? null);

        return (new PodmcpResource($row))->response();
    }

    /**
     * DELETE /api/v1/po/dict/podmcp/{ma_cp}
     */
    public function destroy(string $maCp, PodmcpQuery $query): JsonResponse
    {
        try {
            $query->delete($maCp);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá chi phí '{$maCp}'."]);
    }

    /**
     * Validate payload tạo/sửa.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'ten_cp' => ['nullable', 'string', 'max:100'],
            'tt_pb'  => ['nullable', 'string', 'max:1'],
            'ksd'    => ['nullable', 'boolean'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ];

        if ($isCreate) {
            $rules['ma_cp'] = ['required', 'string', 'max:20'];
        }

        return $request->validate($rules);
    }
}
