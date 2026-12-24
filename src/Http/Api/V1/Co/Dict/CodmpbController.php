<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Co\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Co\Dict\CodmpbResource;
use Diepxuan\Catalog\Queries\Co\Dict\CodmpbQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục BÚT TOÁN PHÂN BỔ TỰ ĐỘNG — **READ-ONLY**, đối xứng 1-1 với web
 * `Co\Dict\Codmpb`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Co\Dict\Codmpb`         | `Api\V1\Co\Dict\CodmpbController`    |
 * | route `co.dict.codmpb`   | route `api.v1.co.dict.codmpb`        |
 * | uri `/simba/co/dict/codmpb` | uri `/api/v1/co/dict/codmpb`      |
 * | Cùng gọi `Queries\Co\Dict\CodmpbQuery`                               |
 *
 * ## ⚠️ PHÂN BIỆT: Codmpb (bút toán) ≠ Copb (phân bổ chi phí)
 *
 * `Codmpb` = **danh mục bút toán** phân bổ (`CoDmPb`), menu `18.90.20`.
 * `Copb`   = **phân bổ chi phí** tự động, menu `18.10.05` — task 468.
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * View `co/dict/codmpb.blade.php` chỉ có 2 ô lọc, không nút thêm/sửa/xoá.
 *
 * ## ⚠️ DỮ LIỆU CHỈ CÓ Ở CÔNG TY 002
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **0** |
 * | 002 | **2** |
 *
 * Endpoint:
 * - GET /api/v1/co/dict/codmpb         danh sách (`?module_id=`)
 * - GET /api/v1/co/dict/codmpb/{id}    chi tiết
 */
final class CodmpbController
{
    /**
     * GET /api/v1/co/dict/codmpb
     */
    public function index(Request $request, CodmpbQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'module_id' => ['nullable', 'string', 'max:10'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);

        return CodmpbResource::collection(
            $query->list(
                $validated['module_id'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/co/dict/codmpb/{id}
     */
    public function show(string $id, Request $request, CodmpbQuery $query): JsonResponse|CodmpbResource
    {
        $moduleId = $request->query('module_id');

        $row = $query->findById(
            $id,
            \is_string($moduleId) ? $moduleId : null,
            \is_string($request->query('ma_cty')) ? $request->query('ma_cty') : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy bút toán phân bổ id '{$id}'.",
            ], 404);
        }

        return new CodmpbResource($row);
    }
}
