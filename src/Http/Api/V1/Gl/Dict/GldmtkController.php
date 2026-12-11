<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Dict\GldmtkResource;
use Diepxuan\Catalog\Queries\Gl\Dict\GldmtkQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

/**
 * API danh mục TÀI KHOẢN KẾ TOÁN — đối xứng 1-1 với màn web `Gl\Dict\Gldmtk`.
 *
 * | Web                       | API                                |
 * |---------------------------|------------------------------------|
 * | `Gl\Dict\Gldmtk`          | `Api\V1\Gl\Dict\GldmtkController`  |
 * | route `gl.dict.gldmtk`    | route `api.v1.gl.dict.gldmtk`      |
 * | uri `/simba/gl/dict/gldmtk` | uri `/api/v1/gl/dict/gldmtk`     |
 * | Cùng gọi `Queries\Gl\Dict\GldmtkQuery`                              |
 *
 * KHÁC BIỆT có chủ đích: web hiện dùng Eloquent `GlDmTk::all()`, còn Query của
 * API dùng SP gốc `asGLGetDMTK` (AGENTS.md §2 ưu tiên SP khi simba-docs có).
 * Hai bên độc lập, không ảnh hưởng nhau.
 *
 * Endpoint:
 * - GET    /api/v1/gl/dict/gldmtk           danh sách (?search=)
 * - POST   /api/v1/gl/dict/gldmtk           tạo mới
 * - GET    /api/v1/gl/dict/gldmtk/{tk}      chi tiết
 * - PUT    /api/v1/gl/dict/gldmtk/{tk}      cập nhật
 * - DELETE /api/v1/gl/dict/gldmtk/{tk}      xoá
 */
final class GldmtkController
{
    /**
     * GET /api/v1/gl/dict/gldmtk
     */
    public function index(Request $request, GldmtkQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return GldmtkResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/gl/dict/gldmtk/{tk}
     */
    public function show(string $tk, GldmtkQuery $query): JsonResponse|GldmtkResource
    {
        $row = $query->findByCode($tk);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy tài khoản '{$tk}'.",
            ], 404);
        }

        return new GldmtkResource($row);
    }

    /**
     * POST /api/v1/gl/dict/gldmtk
     */
    public function store(Request $request, GldmtkQuery $query): JsonResponse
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
                'message' => "Không thể tạo tài khoản '{$result['tk']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['tk'], $data['ma_cty'] ?? null);

        return (new GldmtkResource($row))->response()->setStatusCode(201);
    }

    /**
     * PUT /api/v1/gl/dict/gldmtk/{tk}
     */
    public function update(Request $request, string $tk, GldmtkQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, false);

        try {
            $result = $query->update(
                $tk,
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể cập nhật tài khoản '{$result['tk']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['tk'], $data['ma_cty'] ?? null);

        return (new GldmtkResource($row))->response();
    }

    /**
     * DELETE /api/v1/gl/dict/gldmtk/{tk}
     */
    public function destroy(string $tk, GldmtkQuery $query): JsonResponse
    {
        try {
            $query->delete($tk);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá tài khoản '{$tk}'."]);
    }

    /**
     * Validate payload tạo/sửa.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'ten_tk'  => ['nullable', 'string', 'max:150'],
            'ma_nt'   => ['nullable', 'string', 'max:3'],
            'tk_me'   => ['nullable', 'string', 'max:20'],
            'bac_tk'  => ['nullable', 'integer', 'min:1', 'max:99'],

            'chi_tiet' => ['nullable', 'boolean'],
            'tk_sc'    => ['nullable', 'boolean'],
            'tk_cn'    => ['nullable', 'boolean'],
            'ksd'      => ['nullable', 'boolean'],

            'pp_tinh_tggs_no' => ['nullable', 'string', 'max:1'],
            'pp_tinh_tggs_co' => ['nullable', 'string', 'max:1'],
            'kieu_sd'         => ['nullable', 'string', 'max:1'],

            'so_tk'   => ['nullable', 'string', 'max:50'],
            'ma_ngh'  => ['nullable', 'string', 'max:20'],
            'ten_ngh' => ['nullable', 'string', 'max:100'],
            'tinh_tp' => ['nullable', 'string', 'max:100'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ];

        if ($isCreate) {
            $rules['tk'] = ['required', 'string', 'max:20'];
        }

        return $request->validate($rules);
    }
}
