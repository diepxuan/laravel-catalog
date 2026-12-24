<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Co\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Co\Vch\CopbResource;
use Diepxuan\Catalog\Queries\Co\Vch\CopbQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API PHÂN BỔ CHI PHÍ TỰ ĐỘNG — **READ-ONLY**, đối xứng 1-1 với web `Co\Vch\Copb`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Co\Vch\Copb`            | `Api\V1\Co\Vch\CopbController`       |
 * | route `co.vch.copb`      | route `api.v1.co.vch.copb`           |
 * | uri `/simba/co/vch/copb` | uri `/api/v1/co/vch/copb`           |
 * | Cùng gọi `Queries\Co\Vch\CopbQuery`                                   |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web **chỉ hiển thị** kết quả đọc từ SP read-only. SP ghi `asCOCalcPb` (CÓ
 * INSERT/UPDATE) **chưa gắn nút** trên web — task doc 468 ghi "cần Sếp duyệt
 * riêng". API đối xứng 1-1 nên cũng chỉ đọc.
 *
 * ## ⚠️ DỮ LIỆU CHỈ CÓ Ở CÔNG TY 002
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **0** |
 * | 002 | **2** |
 *
 * App cần gửi `X-Company-Id: 002`, `?nam=`, `?module_id=` (mặc định `CO`).
 *
 * Endpoint:
 * - GET /api/v1/co/vch/copb         danh sách (`?nam=`, `?module_id=`)
 * - GET /api/v1/co/vch/copb/{id}    chi tiết
 */
final class CopbController
{
    /**
     * GET /api/v1/co/vch/copb
     */
    public function index(Request $request, CopbQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'nam'       => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'module_id' => ['nullable', 'string', 'max:10'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);

        return CopbResource::collection(
            $query->list(
                isset($validated['nam']) ? (int) $validated['nam'] : null,
                $validated['module_id'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/co/vch/copb/{id}
     */
    public function show(string $id, Request $request, CopbQuery $query): JsonResponse|CopbResource
    {
        $nam = $request->query('nam');
        $moduleId = $request->query('module_id');

        $row = $query->findById(
            $id,
            \is_numeric($nam) ? (int) $nam : null,
            \is_string($moduleId) ? $moduleId : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy phân bổ chi phí id '{$id}'.",
            ], 404);
        }

        return new CopbResource($row);
    }
}
