<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Si\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Si\Vch\SmffyResource;
use Diepxuan\Catalog\Queries\Si\Vch\SmffyQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **NGÀY ĐẦU NĂM TÀI CHÍNH** `SMFFY` — **READ-ONLY**, đối xứng 1-1 với web
 * `Si\Vch\Smffy` (menu `90.30.26`).
 *
 * | Web                   | API                                  |
 * |-----------------------|--------------------------------------|
 * | `Si\Vch\Smffy`        | `Api\V1\Si\Vch\SmffyController`       |
 * | route `si.vch.smffy`  | route `api.v1.si.vch.smffy`           |
 * | Cùng đọc bảng `SiSetup`                                        |
 *
 * ## Dữ liệu thật
 *
 * Bảng `SiSetup` (mỗi cty 1 dòng):
 *
 * | cty | `ngay_dntc` | `ngay_ks` |
 * |---|---|---|
 * | 001 | `1900-01-01` | `2026-10-30` |
 * | 002 | `1900-01-01` | `2022-04-30` |
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * `asSiUpd_Ngay_dntc` (pMa_cty, pNgay_dntc) — cập nhật ngày đầu năm tài chính.
 * Màn hình hiển thị cấu hình hiện tại, **chưa gắn nút cập nhật**.
 *
 * Endpoint:
 * - GET /api/v1/si/vch/smffy   cấu hình ngày đầu năm TC
 */
final class SmffyController
{
    /**
     * GET /api/v1/si/vch/smffy
     */
    public function index(Request $request, SmffyQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        $rows = $query->list(\is_string($maCty) ? $maCty : null);

        return response()->json([
            'data'    => SmffyResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total' => $rows->count(),
            ],
        ]);
    }
}
