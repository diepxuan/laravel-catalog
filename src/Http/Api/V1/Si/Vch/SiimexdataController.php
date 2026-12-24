<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Si\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Si\Vch\SiimexdataResource;
use Diepxuan\Catalog\Queries\Si\Vch\SiimexdataQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **CHUYỂN SỐ LIỆU IMPORT/EXPORT** `SiImExData` — **READ-ONLY**, đối xứng
 * 1-1 với web `Si\Vch\Siimexdata` (menu `90.30.05`).
 *
 * | Web                    | API                                   |
 * |------------------------|---------------------------------------|
 * | `Si\Vch\Siimexdata`    | `Api\V1\Si\Vch\SiimexdataController`   |
 * | route `si.vch.siimexdata` | route `api.v1.si.vch.siimexdata`     |
 * | Cùng gọi `Queries\Si\Vch\SiimexdataQuery`                              |
 *
 * ## Dữ liệu thật
 *
 * `asSiGetImExDataInfo` (pMa_Cty, pCodeName) → **25 dòng** (cty 001).
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * `asSiInsertImExData` (pXmlData, pTable_name, pWs_id, pNgay1, pNgay2, pProc,
 * pMa_cty, pDel, pMa_ct) — import thật, KHÔNG gọi từ màn hình này.
 *
 * ## 2 bộ lọc
 *
 * `code_name` → `pCodeName` (prefix), `search` (client), `ma_cty`.
 *
 * Endpoint:
 * - GET /api/v1/si/vch/siimexdata   danh sách
 */
final class SiimexdataController
{
    /**
     * GET /api/v1/si/vch/siimexdata
     */
    public function index(Request $request, SiimexdataQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'code_name' => ['nullable', 'string', 'max:20'],
            'search'    => ['nullable', 'string', 'max:100'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list(
            ['code_name' => $validated['code_name'] ?? null, 'search' => $validated['search'] ?? null],
            $validated['ma_cty'] ?? null,
        );

        return response()->json([
            'data'    => SiimexdataResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total' => $rows->count(),
            ],
        ]);
    }
}
