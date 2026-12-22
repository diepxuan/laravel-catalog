<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Dict\SidmtgntResource;
use Diepxuan\Catalog\Queries\Ca\Dict\SidmtgntQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

/**
 * API danh mục TỶ GIÁ NGOẠI TỆ — **READ-ONLY**, đối xứng 1-1 với web
 * `Ca\Dict\Sidmtgnt`.
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `Ca\Dict\Sidmtgnt`         | `Api\V1\Ca\Dict\SidmtgntController`  |
 * | route `ca.dict.sidmtgnt`   | route `api.v1.ca.dict.sidmtgnt`      |
 * | uri `/simba/ca/dict/sidmtgnt` | uri `/api/v1/ca/dict/sidmtgnt`    |
 * | Cùng gọi `Queries\Ca\Dict\SidmtgntQuery`                             |
 *
 * ## KHOÁ COMPOSITE 3 CỘT → URL `{ma_nt}::{ngay_tg}`
 *
 * `SiDmTgNt` có PK = `ma_cty` + `ma_nt` + `ngay_tg`
 * (simba-docs/tables/SiDmTgNt.md). Cùng một ngoại tệ có nhiều tỷ giá theo ngày.
 *
 * ```
 * GET /api/v1/ca/dict/sidmtgnt/USD::2018-10-24
 * ```
 *
 * Dùng `::` (không dùng `-`) vì `ngay_tg` chứa `-` (`2018-10-24`).
 * Response có field `key` dùng lại trực tiếp.
 *
 * `asSIGetDMTGNT` chỉ nhận `pMa_cty` — lọc `?search=` phía PHP.
 *
 * Endpoint (2):
 * - GET /api/v1/ca/dict/sidmtgnt        danh sách (`?search=`)
 * - GET /api/v1/ca/dict/sidmtgnt/{key}  chi tiết
 */
final class SidmtgntController
{
    /**
     * GET /api/v1/ca/dict/sidmtgnt
     */
    public function index(Request $request, SidmtgntQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return SidmtgntResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/ca/dict/sidmtgnt/{key}
     */
    public function show(string $key, SidmtgntQuery $query): JsonResponse|SidmtgntResource
    {
        try {
            [$maNt, $ngayTg] = $this->parseKey($key);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        $row = $query->findByKey($maNt, $ngayTg);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy tỷ giá {$key}.",
            ], 404);
        }

        return new SidmtgntResource($row);
    }

    /**
     * Tách `{ma_nt}::{ngay_tg}`.
     *
     * Dùng `::` vì `ngay_tg` có chứa `-` (`2018-10-24`) — dùng `-` không tách được.
     * Phải đúng 2 phần.
     *
     * @throws InvalidArgumentException
     *
     * @return array{0:string, 1:string}
     */
    private function parseKey(string $key): array
    {
        $parts = explode(SidmtgntQuery::KEY_SEPARATOR, $key);

        if (2 !== \count($parts)) {
            throw new InvalidArgumentException(
                "Khoá '{$key}' không hợp lệ. Định dạng: {ma_nt}::{ngay_tg}, vd 'USD::2018-10-24'."
            );
        }

        [$maNt, $ngayTg] = array_map('trim', $parts);

        if ('' === $maNt || '' === $ngayTg) {
            throw new InvalidArgumentException(
                "Khoá '{$key}' không hợp lệ — không được để trống thành phần nào."
            );
        }

        return [$maNt, $ngayTg];
    }
}
