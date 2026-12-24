<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\In\Proc;

use Diepxuan\Catalog\Http\Resources\V1\In\Proc\IntransferincdvtResource;
use Diepxuan\Catalog\Queries\In\Proc\IntransferincdvtQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

/**
 * API CHUYỂN TỒN KHO SANG NĂM SAU — đối xứng 1-1 với web `In\Proc\Intransferincdvt`
 * (extends `System\Balance\InventoryTransfer`).
 *
 * | Web                                | API                                      |
 * |------------------------------------|------------------------------------------|
 * | `In\Proc\Intransferincdvt`         | `Api\V1\In\Proc\IntransferincdvtController`|
 * | route `in.proc.intransferincdvt`   | route `api.v1.in.proc.intransferincdvt`  |
 * | uri `/simba/in/proc/intransferincdvt` | uri `/api/v1/in/proc/intransferincdvt`|
 * | Cùng gọi `Queries\In\Proc\IntransferincdvtQuery`                            |
 *
 * ## ⚠️ ĐÂY LÀ SP GHI THẬT — KHÔNG PHẢI CRUD DANH MỤC
 *
 * `asINChuyenTonKho` **DELETE** tồn kho năm sau rồi **INSERT** lại từ
 * `afGetTonCuoiVtAll`. Bảng `InCdVt` ~89.897 dòng.
 *
 * | Method | Endpoint | Tác dụng | Ghi DB |
 * |---|---|---|---|
 * | GET  | `/api/v1/in/proc/intransferincdvt` | **xem trước** | ❌ KHÔNG |
 * | POST | `/api/v1/in/proc/intransferincdvt` | **thực hiện** | ✅ **CÓ** |
 *
 * ## Request POST
 *
 * Body: `{ "year": 2025, "ma_kho": "", "ma_cty": "001" }`
 * - `year` bắt buộc; `ma_kho` rỗng = mọi kho (SP dùng `LIKE @pma_kho + '%'`).
 * - SP trả `50012` (ngày đầu năm sau <= ngày khoá sổ) → **422**.
 * - Thành công: SP trả `50015` (DLL) → **200**.
 */
final class IntransferincdvtController
{
    /**
     * GET /api/v1/in/proc/intransferincdvt — **xem trước** (không ghi gì).
     */
    public function index(Request $request, IntransferincdvtQuery $query): JsonResponse|IntransferincdvtResource
    {
        $validated = $request->validate([
            'year'   => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $preview = $query->preview(
                isset($validated['year']) ? (int) $validated['year'] : null,
                $validated['ma_cty'] ?? null,
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return new IntransferincdvtResource($preview);
    }

    /**
     * POST /api/v1/in/proc/intransferincdvt — **thực hiện** (GỌI SP GHI).
     */
    public function store(Request $request, IntransferincdvtQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'year'   => ['required', 'integer', 'min:2000', 'max:2100'],
            'ma_kho' => ['nullable', 'string', 'max:8'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->execute(
                (int) $validated['year'],
                $validated['ma_kho'] ?? null,
                $validated['ma_cty'] ?? null,
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message'       => $result['message'],
                'ret'           => $result['ret'],
                'year'          => (int) $validated['year'],
                'new_year'      => $result['new_year'],
                'transfer_date' => $result['transfer_date'],
            ], 422);
        }

        return response()->json([
            'data' => [
                'year'          => (int) $validated['year'],
                'new_year'      => $result['new_year'],
                'transfer_date' => $result['transfer_date'],
                'ma_kho'        => (string) ($validated['ma_kho'] ?? ''),
                'message'       => "Đã chuyển tồn kho năm {$validated['year']} sang năm {$result['new_year']}.",
            ],
        ]);
    }
}
