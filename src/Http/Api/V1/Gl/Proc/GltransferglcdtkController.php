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

use Diepxuan\Catalog\Http\Resources\V1\Gl\Proc\GltransferglcdtkResource;
use Diepxuan\Catalog\Queries\Gl\Proc\GltransferglcdtkQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

/**
 * API CHUYỂN SỐ DƯ TÀI KHOẢN SANG NĂM SAU — đối xứng 1-1 với web
 * `Gl\Proc\Gltransferglcdtk` (extends `System\Balance\Transfer`).
 *
 * | Web                                  | API                                        |
 * |--------------------------------------|--------------------------------------------|
 * | `Gl\Proc\Gltransferglcdtk`           | `Api\V1\Gl\Proc\GltransferglcdtkController`|
 * | route `gl.proc.gltransferglcdtk`     | route `api.v1.gl.proc.gltransferglcdtk`    |
 * | uri `/simba/gl/proc/gltransferglcdtk` | uri `/api/v1/gl/proc/gltransferglcdtk`    |
 * | Cùng gọi `Queries\Gl\Proc\GltransferglcdtkQuery`                          |
 *
 * ## ⚠️ ĐÂY LÀ SP GHI THẬT — KHÔNG PHẢI CRUD DANH MỤC
 *
 * `asGLChuyenSdTk` INSERT/UPDATE số dư tài khoản (6 INSERT + 5 UPDATE).
 *
 * | Method | Endpoint | Tác dụng | Có ghi DB |
 * |---|---|---|---|
 * | GET  | `/api/v1/gl/proc/gltransferglcdtk` | **xem trước** (preview) | ❌ KHÔNG |
 * | POST | `/api/v1/gl/proc/gltransferglcdtk` | **thực hiện** chuyển số dư | ✅ **CÓ** |
 *
 * Web có preview trên màn rồi nút "Thực hiện chuyển số dư" mới gọi SP.
 * API tách đúng 2 bước đó: GET (preview) → POST (execute).
 *
 * ## SP tự kiểm tra khoá sổ
 *
 * SP trả `pRet = 50012` khi ngày đầu năm sau <= `ngay_ks` → trả **422** kèm
 * thông điệp tiếng Việt (đồng bộ web).
 *
 * ## Request POST
 *
 * Body: `{ "current_year": 2026, "ma_cty": "001" }`
 * - `current_year` bắt buộc — năm lấy số dư chuyển sang năm sau.
 * - `ma_cty` tuỳ chọn — mặc định theo `X-Company-Id`/session.
 */
final class GltransferglcdtkController
{
    /**
     * GET /api/v1/gl/proc/gltransferglcdtk — **xem trước** (không ghi gì).
     */
    public function index(Request $request, GltransferglcdtkQuery $query): JsonResponse|GltransferglcdtkResource
    {
        $validated = $request->validate([
            'current_year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'ma_cty'       => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $preview = $query->preview(
                isset($validated['current_year']) ? (int) $validated['current_year'] : null,
                $validated['ma_cty'] ?? null,
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return new GltransferglcdtkResource($preview);
    }

    /**
     * POST /api/v1/gl/proc/gltransferglcdtk — **thực hiện** (GỌI SP GHI).
     *
     * Chỉ trả 200 khi SP trả `pRet = 0`. Khác 0 → 422 + `ret` + `message`.
     */
    public function store(Request $request, GltransferglcdtkQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'current_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'ma_cty'       => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->execute(
                (int) $validated['current_year'],
                $validated['ma_cty'] ?? null,
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message'       => $result['message'],
                'ret'           => $result['ret'],
                'current_year'  => (int) $validated['current_year'],
                'new_year'      => $result['new_year'],
                'transfer_date' => $result['transfer_date'],
            ], 422);
        }

        return response()->json([
            'data' => [
                'current_year'  => (int) $validated['current_year'],
                'new_year'      => $result['new_year'],
                'transfer_date' => $result['transfer_date'],
                'message'       => "Đã chuyển số dư năm {$validated['current_year']} sang năm {$result['new_year']}.",
            ],
        ]);
    }
}
