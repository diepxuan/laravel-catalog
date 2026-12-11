<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-10
 */

namespace Diepxuan\Catalog\Http\Api\V1\So\Dict;

use Diepxuan\Catalog\Http\Resources\V1\So\Dict\ArdmkhResource;
use Diepxuan\Catalog\Queries\So\Dict\ArdmkhQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

/**
 * API danh mục đối tượng — ĐỐI XỨNG 1-1 với màn web `So\Dict\Ardmkh`.
 *
 * | Web                          | API                                    |
 * |------------------------------|----------------------------------------|
 * | `So\Dict\Ardmkh`             | `Api\V1\So\Dict\ArdmkhController`      |
 * | route `so.dict.ardmkh`       | route `api.v1.so.dict.ardmkh`          |
 * | uri `/simba/so/dict/ardmkh`  | uri `/api/v1/so/dict/ardmkh`           |
 * | Cùng gọi `Queries\So\Dict\ArdmkhQuery`                                |
 *
 * `Po` và `Ca` kế thừa class này, chỉ override `module()` trả `AP`/`CA` —
 * nghiệp vụ vẫn nằm duy nhất trong `ArdmkhQuery`.
 *
 * Endpoint:
 * - GET    /api/v1/{mod}/dict/ardmkh           danh sách
 * - POST   /api/v1/{mod}/dict/ardmkh           tạo mới
 * - GET    /api/v1/{mod}/dict/ardmkh/{ma_kh}   chi tiết
 * - PUT    /api/v1/{mod}/dict/ardmkh/{ma_kh}   cập nhật
 * - DELETE /api/v1/{mod}/dict/ardmkh/{ma_kh}   xoá
 */
class ArdmkhController
{
    /**
     * Module SimbaERP: `AR` (khách hàng), `AP` (nhà cung cấp), `CA` (nhân viên).
     * Subclass override.
     */
    protected function module(): string
    {
        return 'AR';
    }

    /**
     * GET /api/v1/{mod}/dict/ardmkh
     */
    public function index(Request $request, ArdmkhQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:50'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return ArdmkhResource::collection(
            $query->list(
                $this->module(),
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/{mod}/dict/ardmkh/{ma_kh}
     */
    public function show(string $maKh, ArdmkhQuery $query): JsonResponse|ArdmkhResource
    {
        $row = $query->findByCode($this->module(), $maKh);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy đối tượng '{$maKh}'.",
            ], 404);
        }

        return new ArdmkhResource($row);
    }

    /**
     * POST /api/v1/{mod}/dict/ardmkh
     */
    public function store(Request $request, ArdmkhQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, true);

        try {
            $result = $query->create(
                $this->module(),
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể tạo đối tượng '{$result['ma_kh']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($this->module(), $result['ma_kh'], $data['ma_cty'] ?? null);

        return (new ArdmkhResource($row))
            ->response()
            ->setStatusCode(201)
        ;
    }

    /**
     * PUT /api/v1/{mod}/dict/ardmkh/{ma_kh}
     */
    public function update(Request $request, string $maKh, ArdmkhQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, false);

        try {
            $result = $query->update(
                $this->module(),
                $maKh,
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể cập nhật đối tượng '{$result['ma_kh']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($this->module(), $result['ma_kh'], $data['ma_cty'] ?? null);

        return (new ArdmkhResource($row))->response();
    }

    /**
     * DELETE /api/v1/{mod}/dict/ardmkh/{ma_kh}
     */
    public function destroy(string $maKh, ArdmkhQuery $query): JsonResponse
    {
        try {
            $query->delete($this->module(), $maKh);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json([
            'message' => "Đã xoá đối tượng '{$maKh}'.",
        ]);
    }

    /**
     * Validate payload tạo/sửa.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'ten_kh'     => ['nullable', 'string', 'max:128'],
            'ma_so_thue' => ['nullable', 'string', 'max:20'],
            'dia_chi'    => ['nullable', 'string', 'max:128'],
            'tel'        => ['nullable', 'string', 'max:40'],
            'fax'        => ['nullable', 'string', 'max:40'],
            'email'      => ['nullable', 'string', 'max:50'],
            'home_page'  => ['nullable', 'string', 'max:100'],
            'nguoi_gd'   => ['nullable', 'string', 'max:40'],
            'ma_ngh'     => ['nullable', 'string', 'max:20'],
            'ten_nh'     => ['nullable', 'string', 'max:100'],
            'cn_nh'      => ['nullable', 'string', 'max:100'],
            'so_tk_nh'   => ['nullable', 'string', 'max:40'],
            'tinh_tp_nh' => ['nullable', 'string', 'max:100'],
            'tk'         => ['nullable', 'string', 'max:20'],
            'ma_tt'      => ['nullable', 'string', 'max:20'],
            'ma_httt'    => ['nullable', 'string', 'max:20'],
            'ma_httt_po' => ['nullable', 'string', 'max:20'],
            'ma_plkh1'   => ['nullable', 'string', 'max:20'],
            'ma_plkh2'   => ['nullable', 'string', 'max:20'],
            'ma_plkh3'   => ['nullable', 'string', 'max:20'],
            'ma_nhkh'    => ['nullable', 'string', 'max:20'],
            'ghi_chu'    => ['nullable', 'string', 'max:500'],
            'gh_no'      => ['nullable', 'numeric'],
            'han_ck'     => ['nullable', 'numeric'],
            'tl_ck'      => ['nullable', 'numeric'],
            'han_tt'     => ['nullable', 'numeric'],
            'ls_qh'      => ['nullable', 'numeric'],
            'tinh_dt_nb' => ['nullable', 'boolean'],
            'iskh'       => ['nullable', 'boolean'],
            'isncc'      => ['nullable', 'boolean'],
            'isnv'       => ['nullable', 'boolean'],
            'ksd'        => ['nullable', 'boolean'],
            'ma_cty'     => ['nullable', 'string', 'max:3'],
        ];

        if ($isCreate) {
            $rules['ma_kh'] = ['required', 'string', 'max:20'];
        }

        return $request->validate($rules);
    }
}
