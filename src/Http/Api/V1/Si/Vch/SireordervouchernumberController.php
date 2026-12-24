<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Si\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Si\Vch\SireordervouchernumberResource;
use Diepxuan\Catalog\Queries\Si\Vch\SireordervouchernumberQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **SẮP XẾP LẠI SỐ CHỨNG TỪ** `SiReOrderVoucherNumber` — **READ-ONLY**,
 * đối xứng 1-1 với web `Si\Vch\Sireordervouchernumber` (menu `90.30.15`).
 *
 * | Web                              | API                                            |
 * |----------------------------------|------------------------------------------------|
 * | `Si\Vch\Sireordervouchernumber`  | `Api\V1\Si\Vch\SireordervouchernumberController`|
 * | route `si.vch.sireordervouchernumber` | route `api.v1.si.vch.sireordervouchernumber` |
 * | Cùng gọi `Queries\Si\Vch\SireordervouchernumberQuery`                     |
 *
 * ## 4 tham số SP
 *
 * `ngay1` → `pNgay1` (bắt buộc), `ngay2` → `pNgay2` (bắt buộc, >= ngay1),
 * `language` → `pLanguage` (mặc định `vi-VN`), `ma_cty`.
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * `asSiReOrderVoucherNumber` (đánh lại số chứng từ) — **chưa duyệt**, KHÔNG gọi
 * từ màn hình này.
 *
 * ## Dữ liệu thật
 *
 * `asSiGetDmCt4ReOrderVN` → **31 dòng** (cty 001).
 *
 * Endpoint:
 * - GET /api/v1/si/vch/sireordervouchernumber?ngay1=&ngay2=
 */
final class SireordervouchernumberController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/si/vch/sireordervouchernumber
     */
    public function index(Request $request, SireordervouchernumberQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'ngay1'    => ['required', 'date'],
            'ngay2'    => ['required', 'date', 'after_or_equal:ngay1'],
            'language' => ['nullable', 'string', 'max:10'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
        ]);

        $page    = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => SireordervouchernumberResource::collection($paged)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }
}
