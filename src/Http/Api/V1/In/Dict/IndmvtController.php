<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Http\Api\V1\In\Dict;

use Diepxuan\Catalog\Http\Resources\V1\In\Dict\IndmvtResource;
use Diepxuan\Catalog\Queries\In\Dict\IndmvtQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

/**
 * API danh mục VẬT TƯ — đối xứng 1-1 với web `In\Dict\Indmvt`.
 *
 * | Web                       | API                                |
 * |---------------------------|------------------------------------|
 * | `In\Dict\Indmvt`          | `Api\V1\In\Dict\IndmvtController`  |
 * | route `in.dict.indmvt`    | route `api.v1.in.dict.indmvt`      |
 * | uri `/simba/in/dict/indmvt` | uri `/api/v1/in/dict/indmvt`     |
 * | Cùng gọi `Queries\In\Dict\IndmvtQuery`                              |
 *
 * LƯU Ý HIỆU NĂNG: bảng có ~3663 dòng. `asINGetDMVT` là prefix search nên
 * client **nên** truyền `?search=` để giảm tải. Gọi không `search` trả toàn bộ.
 *
 * Endpoint:
 * - GET    /api/v1/in/dict/indmvt           danh sách (?search=)
 * - POST   /api/v1/in/dict/indmvt           tạo mới
 * - GET    /api/v1/in/dict/indmvt/{ma_vt}   chi tiết
 * - PUT    /api/v1/in/dict/indmvt/{ma_vt}   cập nhật
 * - DELETE /api/v1/in/dict/indmvt/{ma_vt}   xoá
 */
final class IndmvtController
{
    /**
     * GET /api/v1/in/dict/indmvt
     */
    public function index(Request $request, IndmvtQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return IndmvtResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/in/dict/indmvt/{ma_vt}
     */
    public function show(string $maVt, IndmvtQuery $query): JsonResponse|IndmvtResource
    {
        $row = $query->findByCode($maVt);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy vật tư '{$maVt}'.",
            ], 404);
        }

        return new IndmvtResource($row);
    }

    /**
     * POST /api/v1/in/dict/indmvt
     */
    public function store(Request $request, IndmvtQuery $query): JsonResponse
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
                'message' => "Không thể tạo vật tư '{$result['ma_vt']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['ma_vt'], $data['ma_cty'] ?? null);

        return (new IndmvtResource($row))->response()->setStatusCode(201);
    }

    /**
     * PUT /api/v1/in/dict/indmvt/{ma_vt}
     */
    public function update(Request $request, string $maVt, IndmvtQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, false);

        try {
            $result = $query->update(
                $maVt,
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể cập nhật vật tư '{$result['ma_vt']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['ma_vt'], $data['ma_cty'] ?? null);

        return (new IndmvtResource($row))->response();
    }

    /**
     * DELETE /api/v1/in/dict/indmvt/{ma_vt}
     */
    public function destroy(string $maVt, IndmvtQuery $query): JsonResponse
    {
        try {
            $query->delete($maVt);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá vật tư '{$maVt}'."]);
    }

    /**
     * Validate payload tạo/sửa.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'ten_vt'   => ['nullable', 'string', 'max:200'],
            'loai'     => ['nullable', 'string', 'max:20'],
            'part_no'  => ['nullable', 'string', 'max:50'],
            'dvt'      => ['nullable', 'string', 'max:20'],

            'dvt_ban'   => ['nullable', 'string', 'max:20'],
            'hs_dvtban' => ['nullable', 'numeric'],
            'dvt_mua'   => ['nullable', 'string', 'max:20'],
            'hs_dvtmua' => ['nullable', 'numeric'],
            'dvdg'      => ['nullable', 'string', 'max:20'],

            'ton_kho' => ['nullable', 'numeric'],
            'gia_ton' => ['nullable', 'numeric'],
            'sl_min'  => ['nullable', 'numeric'],
            'sl_max'  => ['nullable', 'numeric'],

            'tk_vt'   => ['nullable', 'string', 'max:20'],
            'tk_dt'   => ['nullable', 'string', 'max:20'],
            'tk_dtnb' => ['nullable', 'string', 'max:20'],
            'tk_gv'   => ['nullable', 'string', 'max:20'],
            'tk_tl'   => ['nullable', 'string', 'max:20'],
            'tk_ck'   => ['nullable', 'string', 'max:20'],

            'ma_thue' => ['nullable', 'string', 'max:20'],
            'tinh_gt' => ['nullable', 'boolean'],
            'ts_nk'   => ['nullable', 'numeric'],
            'ts_gtgt' => ['nullable', 'numeric'],
            'ts_xk'   => ['nullable', 'numeric'],
            'ts_ttdb' => ['nullable', 'numeric'],

            'ma_nhvt'  => ['nullable', 'string', 'max:20'],
            'ma_nhvat' => ['nullable', 'string', 'max:20'],

            'ma_kho'   => ['nullable', 'string', 'max:20'],
            'ma_vitri' => ['nullable', 'string', 'max:20'],
            'ma_lo'    => ['nullable', 'string', 'max:20'],
            'co_ct'    => ['nullable', 'boolean'],

            'nha_sx'  => ['nullable', 'string', 'max:100'],
            'nha_pp'  => ['nullable', 'string', 'max:100'],
            'nuoc_sx' => ['nullable', 'string', 'max:100'],
            'ghi_chu' => ['nullable', 'string', 'max:500'],
            'ksd'     => ['nullable', 'boolean'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ];

        if ($isCreate) {
            $rules['ma_vt'] = ['required', 'string', 'max:20'];
        }

        return $request->validate($rules);
    }
}
