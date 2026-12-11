<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-10
 */

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Dict\CadmkuResource;
use Diepxuan\Catalog\Queries\Ca\Dict\CadmkuQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

/**
 * API danh mục KHẾ ƯỚC — đối xứng 1-1 với màn web `Ca\Dict\Cadmku`.
 *
 * | Web                          | API                                |
 * |------------------------------|------------------------------------|
 * | `Ca\Dict\Cadmku`             | `Api\V1\Ca\Dict\CadmkuController`  |
 * | route `ca.dict.cadmku`       | route `api.v1.ca.dict.cadmku`      |
 * | uri `/simba/ca/dict/cadmku`  | uri `/api/v1/ca/dict/cadmku`       |
 * | Cùng gọi `Queries\Ca\Dict\CadmkuQuery`                                |
 *
 * Endpoint:
 * - GET    /api/v1/ca/dict/cadmku           danh sách (lọc `?search=`)
 * - POST   /api/v1/ca/dict/cadmku           tạo mới
 * - GET    /api/v1/ca/dict/cadmku/{ma_ku}   chi tiết
 * - PUT    /api/v1/ca/dict/cadmku/{ma_ku}   cập nhật
 * - DELETE /api/v1/ca/dict/cadmku/{ma_ku}   xoá
 */
final class CadmkuController
{
    /**
     * GET /api/v1/ca/dict/cadmku
     */
    public function index(Request $request, CadmkuQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return CadmkuResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/ca/dict/cadmku/{ma_ku}
     */
    public function show(string $maKu, CadmkuQuery $query): JsonResponse|CadmkuResource
    {
        $row = $query->findByCode($maKu);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy khế ước '{$maKu}'.",
            ], 404);
        }

        return new CadmkuResource($row);
    }

    /**
     * POST /api/v1/ca/dict/cadmku
     */
    public function store(Request $request, CadmkuQuery $query): JsonResponse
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
                'message' => "Không thể tạo khế ước '{$result['ma_ku']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['ma_ku'], $data['ma_cty'] ?? null);

        return (new CadmkuResource($row))->response()->setStatusCode(201);
    }

    /**
     * PUT /api/v1/ca/dict/cadmku/{ma_ku}
     */
    public function update(Request $request, string $maKu, CadmkuQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, false);

        try {
            $result = $query->update(
                $maKu,
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể cập nhật khế ước '{$result['ma_ku']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['ma_ku'], $data['ma_cty'] ?? null);

        return (new CadmkuResource($row))->response();
    }

    /**
     * DELETE /api/v1/ca/dict/cadmku/{ma_ku}
     */
    public function destroy(string $maKu, CadmkuQuery $query): JsonResponse
    {
        try {
            $query->delete($maKu);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá khế ước '{$maKu}'."]);
    }

    /**
     * Validate payload tạo/sửa.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'ten_ku'      => ['nullable', 'string', 'max:200'],
            'so_ku'       => ['nullable', 'string', 'max:20'],
            'ngay_vay'    => ['nullable', 'date'],
            'ngay_ky'     => ['nullable', 'date'],
            'ngay_dh'     => ['nullable', 'date'],
            'ngay_ngung'  => ['nullable', 'date'],
            'thoi_han'    => ['nullable', 'string', 'max:20'],
            'ma_hd'       => ['nullable', 'string', 'max:20'],

            'ma_tscd'     => ['nullable', 'string', 'max:20'],
            'ten_tscd'    => ['nullable', 'string', 'max:200'],
            'ma_nh'       => ['nullable', 'string', 'max:20'],
            'ma_loai'     => ['nullable', 'string', 'max:20'],
            'nguyen_gia'  => ['nullable', 'numeric'],
            'ty_le_kh'    => ['nullable', 'numeric'],
            'so_kh_thang' => ['nullable', 'numeric'],
            'gia_tri_ha'  => ['nullable', 'numeric'],
            'ngay_mua'    => ['nullable', 'date'],
            'ngay_sd'     => ['nullable', 'date'],

            'tk_nguyen_gia' => ['nullable', 'string', 'max:20'],
            'tk_kh'         => ['nullable', 'string', 'max:20'],
            'tk_cp'         => ['nullable', 'string', 'max:20'],
            'tk_cp_pt'      => ['nullable', 'string', 'max:20'],
            'tk_vay'        => ['nullable', 'string', 'max:20'],

            'ma_nt'    => ['nullable', 'string', 'max:3'],
            'tien_nt'  => ['nullable', 'numeric'],
            'tien'     => ['nullable', 'numeric'],
            'lai_suat' => ['nullable', 'numeric'],
            'ls_qh'    => ['nullable', 'numeric'],

            'tinh_theo'   => ['nullable', 'string', 'max:20'],
            'phuong_phap' => ['nullable', 'string', 'max:20'],
            'ky_tt_goc'   => ['nullable', 'string', 'max:20'],
            'ky_tt_lai'   => ['nullable', 'string', 'max:20'],

            'dien_giai' => ['nullable', 'string', 'max:500'],
            'ghi_chu'   => ['nullable', 'string', 'max:500'],
            'ksd'       => ['nullable', 'boolean'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ];

        if ($isCreate) {
            $rules['ma_ku'] = ['required', 'string', 'max:20'];
        }

        return $request->validate($rules);
    }
}
