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

use Diepxuan\Catalog\Http\Resources\V1\Gl\Dict\GldmkcResource;
use Diepxuan\Catalog\Queries\Gl\Dict\GldmkcQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục BÚT TOÁN KẾT CHUYỂN TỰ ĐỘNG — **READ-ONLY**, đối xứng 1-1 với
 * web `Gl\Dict\Gldmkc`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Gl\Dict\Gldmkc`         | `Api\V1\Gl\Dict\GldmkcController`    |
 * | route `gl.dict.gldmkc`   | route `api.v1.gl.dict.gldmkc`        |
 * | uri `/simba/gl/dict/gldmkc` | uri `/api/v1/gl/dict/gldmkc`      |
 * | Cùng gọi `Queries\Gl\Dict\GldmkcQuery`                               |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web component **chỉ hiển thị** bảng (view không có nút thêm/sửa/xoá). API
 * đối xứng 1-1 nên cũng chỉ đọc. Bảng có khoá chính 6 cột nên định danh qua
 * URL phức tạp — xem `GldmkcQuery`.
 *
 * Endpoint (chỉ 2):
 * - GET    /api/v1/gl/dict/gldmkc          danh sách (?moduleid=GL|CO)
 * - GET    /api/v1/gl/dict/gldmkc/{id}    chi tiết
 */
class GldmkcController
{
    /**
     * Module mặc định khi client không truyền `?moduleid=`.
     *
     * Subclass `Co\Dict\GldmkcController` override thành `CO`. Xem
     * `docs/tasks/470` — 2 menu dùng chung bảng, `moduleid` quyết định dữ liệu.
     */
    protected function defaultModuleId(): string
    {
        return GldmkcQuery::DEFAULT_MODULE;
    }

    /**
     * GET /api/v1/gl/dict/gldmkc
     *
     * `?moduleid=` (mặc định theo module) — 2 menu dùng chung bảng.
     */
    public function index(Request $request, GldmkcQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'moduleid' => ['nullable', 'string', 'in:GL,CO,gl,co'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        return GldmkcResource::collection(
            $query->list(
                $validated['moduleid'] ?? $this->defaultModuleId(),
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/gl/dict/gldmkc/{id}
     */
    public function show(string $id, Request $request, GldmkcQuery $query): JsonResponse|GldmkcResource
    {
        $moduleid = $request->query('moduleid');

        $row = $query->findById(
            $id,
            \is_string($moduleid) ? $moduleid : $this->defaultModuleId(),
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy bút toán kết chuyển id '{$id}'.",
            ], 404);
        }

        return new GldmkcResource($row);
    }

    /**
     * POST /api/v1/gl/dict/gldmkc — tạo bút toán kết chuyển (task 551).
     */
    public function store(Request $request, GldmkcQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);
        $module = $request->input('moduleid');

        try {
            $result = $query->create($data, \is_string($module) ? $module : null, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã tạo bút toán kết chuyển #{$result['stt']}.", 'stt' => $result['stt']], 201);
    }

    /**
     * PUT /api/v1/gl/dict/gldmkc/{id} — cập nhật (task 551).
     */
    public function update(Request $request, string $id, GldmkcQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);
        $module = $request->input('moduleid');

        try {
            $result = $query->update($data, \is_string($module) ? $module : null, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã cập nhật bút toán kết chuyển #{$result['stt']}."]);
    }

    /**
     * DELETE /api/v1/gl/dict/gldmkc/{id} — xoá (task 551).
     * Cần stt, tk, tk_du từ bản ghi (id là PK của bảng).
     */
    public function destroy(string $id, Request $request, GldmkcQuery $query): JsonResponse
    {
        $moduleid = $request->query('moduleid');
        $maCty = $request->query('ma_cty');
        $module = \is_string($moduleid) ? $moduleid : null;
        $cty = \is_string($maCty) ? $maCty : null;

        $row = $query->findById($id, $module, $cty);
        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy bút toán kết chuyển id '{$id}'."], 404);
        }
        $get = static fn (string $k): string => (string) (is_array($row) ? ($row[$k] ?? '') : ($row->{$k} ?? ''));

        try {
            $query->delete($get('stt'), $get('tk'), $get('tk_du'), $module ?? 'GL', $cty);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá bút toán kết chuyển id '{$id}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'stt'       => ['required', 'integer', 'min:1'],
            'ten_bt'    => ['required', 'string', 'max:255'],
            'tk'        => ['required', 'string', 'max:20'],
            'loai_kc'   => ['required', 'string', 'max:5'],
            'tk_du'     => ['nullable', 'string', 'max:20'],
            'so_ct'     => ['nullable', 'string', 'max:50'],
            'old_tk'    => ['nullable', 'string', 'max:20'],
            'old_tk_du' => ['nullable', 'string', 'max:20'],
            'moduleid'  => ['nullable', 'string', 'max:5'],
            'kc_spct'   => ['nullable', 'boolean'],
            'kc_bp'     => ['nullable', 'boolean'],
            'kc_hd'     => ['nullable', 'boolean'],
            'kc_phi'    => ['nullable', 'boolean'],
            'kc_dt_ps'  => ['nullable', 'boolean'],
            'kc_lo'     => ['nullable', 'boolean'],
            'ksd'       => ['nullable', 'boolean'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);
    }
}
