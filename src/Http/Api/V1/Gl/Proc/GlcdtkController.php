<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Proc;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Proc\GlcdtkResource;
use Diepxuan\Catalog\Queries\Gl\Proc\GlcdtkQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API SỐ DƯ ĐẦU KỲ CÁC TÀI KHOẢN — **READ-ONLY**, đối xứng 1-1 với web
 * `Gl\Proc\Glcdtk`.
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `Gl\Proc\Glcdtk`           | `Api\V1\Gl\Proc\GlcdtkController`    |
 * | route `gl.proc.glcdtk`     | route `api.v1.gl.proc.glcdtk`        |
 * | uri `/simba/gl/proc/glcdtk` | uri `/api/v1/gl/proc/glcdtk`       |
 * | Cùng gọi `Queries\Gl\Proc\GlcdtkQuery`                               |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * View `gl/proc/glcdtk.blade.php` chỉ có bảng + ô lọc năm, không nút
 * thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## Lọc theo năm (`?nam=`)
 *
 * SP `asGLGetCdTk` (pMa_cty, pNam) — web có ô lọc năm. API nhận `?nam=` (mặc
 * định năm hiện tại — đồng bộ `Glcdtk::mount()`).
 *
 * ## Dữ liệu thật
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **98** (năm 2016) |
 * | 002 | **96** |
 *
 * Endpoint:
 * - GET /api/v1/gl/proc/glcdtk         danh sách (`?nam=`)
 * - GET /api/v1/gl/proc/glcdtk/{tk}    chi tiết theo tài khoản
 */
final class GlcdtkController
{
    /**
     * GET /api/v1/gl/proc/glcdtk
     */
    public function index(Request $request, GlcdtkQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'nam'    => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return GlcdtkResource::collection(
            $query->list(
                isset($validated['nam']) ? (int) $validated['nam'] : null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/gl/proc/glcdtk/{tk}
     */
    public function show(string $tk, Request $request, GlcdtkQuery $query): JsonResponse|GlcdtkResource
    {
        $nam = $request->query('nam');
        $maCty = $request->query('ma_cty');

        $row = $query->findByCode(
            $tk,
            \is_numeric($nam) ? (int) $nam : null,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy tài khoản '{$tk}'.",
            ], 404);
        }

        return new GlcdtkResource($row);
    }
}
