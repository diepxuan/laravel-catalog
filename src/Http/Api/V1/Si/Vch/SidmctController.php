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
class SidmctController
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

    /**
     * PUT /api/v1/si/vch/sidmct/{ma_ct} — cập nhật khai báo CT (task 557, edit-only).
     */
    public function update(Request $request, string $maCt, SidmctQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ten_ct'             => ['required', 'string', 'max:255'],
            'phan_he'            => ['nullable', 'string', 'max:20'],
            'ma_ct_me'           => ['nullable', 'string', 'max:20'],
            'tk_no'              => ['nullable', 'string', 'max:20'],
            'tk_co'              => ['nullable', 'string', 'max:20'],
            'ma_nt'              => ['nullable', 'string', 'max:10'],
            'so_lien'            => ['nullable', 'integer'],
            'stt_nkc'            => ['nullable', 'integer'],
            'stt_ntxt'           => ['nullable', 'integer'],
            'ct_dc'              => ['nullable', 'boolean'],
            'loc_nsd'            => ['nullable', 'boolean'],
            'vv'                 => ['nullable', 'boolean'],
            'spct'               => ['nullable', 'boolean'],
            'phi'                => ['nullable', 'boolean'],
            'bp'                 => ['nullable', 'boolean'],
            'lo'                 => ['nullable', 'boolean'],
            'sp_post'            => ['nullable', 'string', 'max:50'],
            'sp_process'         => ['nullable', 'string', 'max:50'],
            'ph'                 => ['nullable', 'string', 'max:50'],
            'sd'                 => ['nullable', 'boolean'],
            'nxt'                => ['nullable', 'string', 'max:50'],
            'menuid'             => ['nullable', 'string', 'max:50'],
            'vn_prefix'          => ['nullable', 'string', 'max:20'],
            'vn_sequence'        => ['nullable', 'integer'],
            'vn_postfix'         => ['nullable', 'string', 'max:20'],
            'vn_pattern'         => ['nullable', 'string', 'max:50'],
            'vn_width'           => ['nullable', 'integer'],
            'kieu_trung_so_ct'   => ['nullable', 'integer'],
            'language'           => ['nullable', 'string', 'max:10'],
            'ma_cty'             => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->update($maCt, $data, $data['ma_cty'] ?? null);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã cập nhật khai báo chứng từ '{$result['ma_ct']}'."]);
    }
}
