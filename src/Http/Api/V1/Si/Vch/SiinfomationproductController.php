<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Si\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Si\Vch\SiinfomationproductResource;
use Diepxuan\Catalog\Queries\Si\Vch\SiinfomationproductQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **THÔNG TIN SẢN PHẨM & BẢN QUYỀN** `SiInfomationProduct` — **READ-ONLY**,
 * đối xứng 1-1 với web `Si\Vch\Siinfomationproduct`.
 *
 * | Web                            | API                                          |
 * |--------------------------------|----------------------------------------------|
 * | `Si\Vch\Siinfomationproduct`   | `Api\V1\Si\Vch\SiinfomationproductController`|
 * | route `si.vch.siinfomationproduct` | route `api.v1.si.vch.siinfomationproduct` |
 * | Cùng đọc bảng `SiDmProduct`                                    |
 *
 * ## Dữ liệu thật
 *
 * `SiDmProduct` **3 dòng** — `ProductID`, `ProductName`, `Description`.
 *
 * ## Chỉ đọc
 *
 * Form gốc chỉ hiển thị thông tin (tên sản phẩm, phiên bản, công ty, database,
 * website/email) — không thêm/sửa/xoá.
 *
 * Endpoint:
 * - GET /api/v1/si/vch/siinfomationproduct   danh sách
 */
final class SiinfomationproductController
{
    /**
     * GET /api/v1/si/vch/siinfomationproduct
     */
    public function index(Request $request, SiinfomationproductQuery $query): JsonResponse
    {
        $rows = $query->list();

        return response()->json([
            'data'    => SiinfomationproductResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total' => $rows->count(),
            ],
        ]);
    }
}
