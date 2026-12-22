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

use Diepxuan\Catalog\Http\Resources\V1\Co\Dict\CodmspctResource;
use Diepxuan\Catalog\Queries\Co\Dict\CodmspctQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục SẢN PHẨM / CÔNG TRÌNH — **READ-ONLY**, đối xứng 1-1 với web
 * `Co\Dict\Codmspct`.
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `Co\Dict\Codmspct`         | `Api\V1\Co\Dict\CodmspctController`  |
 * | route `co.dict.codmspct`   | route `api.v1.co.dict.codmspct`      |
 * | uri `/simba/co/dict/codmspct` | uri `/api/v1/co/dict/codmspct`    |
 * | Cùng gọi `Queries\Co\Dict\CodmspctQuery`                              |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web không có nút thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## 2 menu dùng chung bảng — lọc theo `san_pham`
 *
 * | Route | `san_pham` | Nội dung |
 * |---|---|---|
 * | `co.dict.codmspct189002` | `'1'` | **Sản phẩm** (19 dòng @001) |
 * | `co.dict.codmspct189005` | `'0'` | **Công trình** (0 dòng) |
 *
 * Endpoint:
 * - GET /api/v1/co/dict/codmspct          danh sách (`?san_pham=1|0`, `?search=`)
 * - GET /api/v1/co/dict/codmspct/{ma_spct} chi tiết
 */
class CodmspctController
{
    /** Giá trị `pIsSP` mặc định của route — subclass override. */
    protected function defaultIsSp(): string
    {
        return CodmspctQuery::SAN_PHAM;
    }

    /**
     * GET /api/v1/co/dict/codmspct
     *
     * `?san_pham=1` = sản phẩm (mặc định của route base), `0` = công trình.
     */
    public function index(Request $request, CodmspctQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'san_pham' => ['nullable', 'string', 'in:0,1'],
            'search'   => ['nullable', 'string', 'max:20'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        return CodmspctResource::collection(
            $query->list(
                $validated['san_pham'] ?? $this->defaultIsSp(),
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/co/dict/codmspct/{ma_spct}
     */
    public function show(string $maSpct, Request $request, CodmspctQuery $query): JsonResponse|CodmspctResource
    {
        $isSp = $request->query('san_pham');

        $row = $query->findByCode(
            $maSpct,
            \is_string($isSp) ? $isSp : $this->defaultIsSp(),
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy sản phẩm / công trình '{$maSpct}'.",
            ], 404);
        }

        return new CodmspctResource($row);
    }
}
