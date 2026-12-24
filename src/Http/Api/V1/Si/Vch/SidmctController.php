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

use Diepxuan\Catalog\Http\Resources\V1\Si\Vch\SidmctResource;
use Diepxuan\Catalog\Queries\Si\Vch\SidmctQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục KHAI BÁO MÀN HÌNH NHẬP CHỨNG TỪ — **READ-ONLY**, đối xứng 1-1
 * với web `Si\Vch\Sidmct`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Si\Vch\Sidmct`          | `Api\V1\Si\Vch\SidmctController`     |
 * | route `si.vch.sidmct`    | route `api.v1.si.vch.sidmct`         |
 * | uri `/simba/si/vch/sidmct` | uri `/api/v1/si/vch/sidmct`        |
 * | Cùng gọi `Queries\Si\Vch\SidmctQuery`                                |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web chỉ hiển thị bảng + 2 ô lọc (`pPhan_he`, `pMa_ct`). API đối xứng 1-1 nên
 * chỉ đọc.
 *
 * Endpoint:
 * - GET /api/v1/si/vch/sidmct         danh sách (`?search=`, `?phan_he=`)
 * - GET /api/v1/si/vch/sidmct/{ma_ct} chi tiết
 */
final class SidmctController
{
    /**
     * GET /api/v1/si/vch/sidmct
     */
    public function index(Request $request, SidmctQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search'  => ['nullable', 'string', 'max:3'],
            'phan_he' => ['nullable', 'string', 'max:10'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ]);

        return SidmctResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['phan_he'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/si/vch/sidmct/{ma_ct}
     */
    public function show(string $maCt, Request $request, SidmctQuery $query): JsonResponse|SidmctResource
    {
        $phanHe = $request->query('phan_he');

        $row = $query->findByCode(
            $maCt,
            \is_string($phanHe) ? $phanHe : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy khai báo chứng từ '{$maCt}'.",
            ], 404);
        }

        return new SidmctResource($row);
    }
}
