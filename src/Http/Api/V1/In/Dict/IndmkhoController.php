<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Http\Api\V1\In\Dict;

use Diepxuan\Catalog\Http\Resources\V1\In\Dict\IndmkhoResource;
use Diepxuan\Catalog\Queries\In\Dict\IndmkhoQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục kho hàng — ĐỐI XỨNG 1-1 với màn web `In\Dict\Indmkho`.
 *
 * | Web                                  | API                                        |
 * |--------------------------------------|--------------------------------------------|
 * | `In\Dict\Indmkho` (component)        | `Api\V1\In\Dict\IndmkhoController`         |
 * | route `in.dict.indmkho`              | route `api.v1.in.dict.indmkho`             |
 * | uri `/simba/in/dict/indmkho`         | uri `/api/v1/in/dict/indmkho`              |
 * | Cùng gọi `Queries\In\Dict\IndmkhoQuery`  | Cùng gọi `Queries\In\Dict\IndmkhoQuery`        |
 *
 * Controller MỎNG có chủ đích: validate → Query → Resource.
 * KHÔNG chứa nghiệp vụ — nghiệp vụ nằm trong `IndmkhoQuery` để web và app dùng
 * chung, không lệch nhau.
 */
class IndmkhoController
{
    /**
     * GET /api/v1/in/dict/indmkho
     */
    public function index(Request $request, IndmkhoQuery $query): AnonymousResourceCollection
    {
        // Ngữ cảnh công ty lấy từ header `X-Company-Id` (middleware
        // ResolveApiContext) hoặc session. Query param `ma_cty` chỉ giữ để
        // tương thích ngược — ưu tiên header.
        $validated = $request->validate([
            'ma_kho' => ['nullable', 'string', 'max:20'],
        ]);

        return IndmkhoResource::collection(
            $query->list(
                null,   // null = RequestContext quyết định (header/session)
                $validated['ma_kho'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/in/dict/indmkho/{ma_kho}
     */
    public function show(Request $request, string $maKho, IndmkhoQuery $query): JsonResponse|IndmkhoResource
    {
        $row = $query->findByCode($maKho);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy kho '{$maKho}'.",
            ], 404);
        }

        return new IndmkhoResource($row);
    }

    /**
     * POST /api/v1/in/dict/indmkho — tạo kho (task 579).
     */
    public function store(Request $request, IndmkhoQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ma_kho'    => ['required', 'string', 'max:20'],
            'ten_kho'   => ['required', 'string', 'max:255'],
            'kho_dl'    => ['nullable', 'boolean'],
            'tk_dl'     => ['nullable', 'string', 'max:20'],
            'stt_ntxt'  => ['nullable', 'integer', 'min:0'],
            'dia_chi'   => ['nullable', 'string', 'max:255'],
            'nguoi_lh'  => ['nullable', 'string', 'max:100'],
            'tel'       => ['nullable', 'string', 'max:50'],
            'fax'       => ['nullable', 'string', 'max:50'],
            'email'     => ['nullable', 'string', 'max:100'],
            'ksd'       => ['nullable', 'boolean'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể tạo kho '{$result['ma_kho']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        return response()->json(['message' => "Đã tạo kho '{$result['ma_kho']}'."], 201);
    }

    /**
     * PUT /api/v1/in/dict/indmkho/{ma_kho} — cập nhật kho (task 579).
     */
    public function update(Request $request, string $maKho, IndmkhoQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ten_kho'   => ['required', 'string', 'max:255'],
            'kho_dl'    => ['nullable', 'boolean'],
            'tk_dl'     => ['nullable', 'string', 'max:20'],
            'stt_ntxt'  => ['nullable', 'integer', 'min:0'],
            'dia_chi'   => ['nullable', 'string', 'max:255'],
            'nguoi_lh'  => ['nullable', 'string', 'max:100'],
            'tel'       => ['nullable', 'string', 'max:50'],
            'fax'       => ['nullable', 'string', 'max:50'],
            'email'     => ['nullable', 'string', 'max:100'],
            'ksd'       => ['nullable', 'boolean'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->update($maKho, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể cập nhật kho '{$result['ma_kho']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        return response()->json(['message' => "Đã cập nhật kho '{$result['ma_kho']}'."]);
    }

    /**
     * DELETE /api/v1/in/dict/indmkho/{ma_kho} — xoá kho (task 579).
     */
    public function destroy(string $maKho, Request $request, IndmkhoQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maKho, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá kho '{$maKho}'."]);
    }
}
