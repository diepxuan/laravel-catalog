<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Si\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Si\Vch\WebsiteResource;
use Diepxuan\Catalog\Queries\Si\Vch\WebsiteQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục WEBSITE (Magento) — **READ-ONLY**, đối xứng 1-1 với web
 * `Si\Vch\Website`.
 *
 * | Web                       | API                                  |
 * |---------------------------|--------------------------------------|
 * | `Si\Vch\Website`          | `Api\V1\Si\Vch\WebsiteController`    |
 * | route `si.vch.website`    | route `api.v1.si.vch.website`        |
 * | uri `/simba/si/vch/website` | uri `/api/v1/si/vch/website`      |
 * | Cùng gọi `Queries\Si\Vch\WebsiteQuery`                               |
 *
 * ## Nguồn dữ liệu KHÁC — Magento REST API, KHÔNG phải SP SQL Server
 *
 * Nên cũng **KHÔNG nhận `pMa_cty`** và không phụ thuộc công ty đang chọn.
 * Dữ liệu gồm website + store view + store config.
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web component chỉ hiển thị bảng (không nút thêm/sửa/xoá).
 *
 * ## ⚠️ Magento chưa cấu hình
 *
 * `MAGENTO_*` env trống → API Magento lỗi. Web trả 200 + error message; API
 * này trả `data: []` + `meta.error` để app hiển thị được thân thiện.
 *
 * Endpoint:
 * - GET /api/v1/si/vch/website           danh sách website kèm store view
 * - GET /api/v1/si/vch/website/{code}    chi tiết theo website code
 */
final class WebsiteController
{
    /**
     * GET /api/v1/si/vch/website
     */
    public function index(WebsiteQuery $query): AnonymousResourceCollection
    {
        $websites = $query->list();

        $response = WebsiteResource::collection($websites);

        $error = $query->lastError();

        if (null !== $error) {
            $response = $response->additional(['meta' => ['error' => $error]]);
        }

        return $response;
    }

    /**
     * GET /api/v1/si/vch/website/{code}
     */
    public function show(string $code, WebsiteQuery $query): JsonResponse|WebsiteResource
    {
        $row = $query->findByCode($code);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy website '{$code}'.",
            ], 404);
        }

        return new WebsiteResource($row);
    }
}
