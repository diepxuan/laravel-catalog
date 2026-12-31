<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt\GldmctgsResource;
use Diepxuan\Catalog\Queries\Gl\Rpt\GldmctgsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API KHAI BÁO CÁCH ĐÁNH CHỨNG TỪ GHI SỔ — **READ-ONLY**, đối xứng 1-1 với web
 * `Gl\Rpt\Gldmctgs` (extends `AbstractReport`).
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `Gl\Rpt\Gldmctgs`          | `Api\V1\Gl\Rpt\GldmctgsController`   |
 * | route `gl.rpt.gldmctgs`    | route `api.v1.gl.rpt.gldmctgs`       |
 * | uri `/simba/gl/rpt/gldmctgs` | uri `/api/v1/gl/rpt/gldmctgs`      |
 * | Cùng gọi `Queries\Gl\Rpt\GldmctgsQuery`                              |
 *
 * ## ĐÂY LÀ BÁO CÁO (Rpt) — khác CRUD danh mục
 *
 * Web là **report shell**: chỉ hiển thị bảng + xuất CSV, không nút thêm/sửa/xoá.
 *
 * ## SP KHÔNG CÓ THAM SỐ NGÀY
 *
 * `asGLGetDMCTGS` (pMa_cty, pMa_ct) — web override `validateReport()` để bỏ
 * validation ngày. API chỉ có `?ma_ct=`.
 *
 * ## ⚠️ Trả cột động (rows + columns)
 *
 * Response là **danh sách dòng** kèm `columns` (tên cột SP trả) để client dựng
 * bảng — giống báo cáo web. Dữ liệu: **26 dòng** ở cả 2 công ty.
 *
 * Endpoint:
 * - GET /api/v1/gl/rpt/gldmctgs          danh sách (`?ma_ct=`)
 * - GET /api/v1/gl/rpt/gldmctgs/{tag}    một dòng theo `tag`
 */
class GldmctgsController
{
    /**
     * GET /api/v1/gl/rpt/gldmctgs
     */
    public function index(Request $request, GldmctgsQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'ma_ct'  => ['nullable', 'string', 'max:3'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list(
            $validated['ma_ct'] ?? null,
            $validated['ma_cty'] ?? null,
        );

        return response()->json([
            'data'    => GldmctgsResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total' => $rows->count(),
            ],
        ]);
    }

    /**
     * GET /api/v1/gl/rpt/gldmctgs/{tag}
     */
    public function show(string $tag, Request $request, GldmctgsQuery $query): JsonResponse|GldmctgsResource
    {
        $maCt = $request->query('ma_ct');
        $maCty = $request->query('ma_cty');

        $row = $query->findByTag(
            $tag,
            \is_string($maCt) ? $maCt : null,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy khai báo cách đánh chứng từ '{$tag}'.",
            ], 404);
        }

        return new GldmctgsResource($row);
    }

    /**
     * POST /api/v1/gl/rpt/gldmctgs — tạo khai báo CTGS (task 553).
     */
    public function store(Request $request, GldmctgsQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo khai báo '{$result['ma_ct']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo khai báo CTGS '{$result['ma_ct']}'."], 201);
    }

    /**
     * PUT /api/v1/gl/rpt/gldmctgs/{ma_ct} — cập nhật (task 553).
     */
    public function update(Request $request, string $maCt, GldmctgsQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->update($maCt, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_ct']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật khai báo CTGS '{$result['ma_ct']}'."]);
    }

    /**
     * DELETE /api/v1/gl/rpt/gldmctgs/{ma_ct} — xoá (task 553).
     */
    public function destroy(string $maCt, Request $request, GldmctgsQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maCt, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá khai báo CTGS '{$maCt}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_ct'    => ['required', 'string', 'max:3'],
            'ten_ctgs' => ['required', 'string', 'max:50'],
            'so_hieu'  => ['required', 'string', 'max:3'],
            'tk'       => ['nullable', 'string', 'max:20'],
            'ngay'     => ['nullable', 'integer', 'min:0'],
            'stt'      => ['nullable', 'integer', 'min:0'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);
    }
}
