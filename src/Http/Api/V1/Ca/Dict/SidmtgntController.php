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
class SidmtgntController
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

    /**
     * POST /api/v1/ca/dict/sidmtgnt — tạo tỷ giá (task 538).
     */
    public function store(Request $request, SidmtgntQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo tỷ giá '{$result['key']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo tỷ giá '{$result['key']}'.", 'key' => $result['key']], 201);
    }

    /**
     * PUT /api/v1/ca/dict/sidmtgnt/{key} — cập nhật (task 538).
     */
    public function update(Request $request, string $key, SidmtgntQuery $query): JsonResponse
    {
        [$maNt, $ngayTg] = $this->parseKey($key);
        $data = $this->validatePayload($request);
        $data['ma_nt'] = $maNt;
        $data['ngay_tg'] = $ngayTg;

        try {
            $result = $query->update($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật tỷ giá '{$key}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật tỷ giá '{$key}'."]);
    }

    /**
     * DELETE /api/v1/ca/dict/sidmtgnt/{key} — xoá (task 538).
     */
    public function destroy(string $key, Request $request, SidmtgntQuery $query): JsonResponse
    {
        [$maNt, $ngayTg] = $this->parseKey($key);
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maNt, $ngayTg, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá tỷ giá '{$key}'."]);
    }

    /**
     * @return array{0:string,1:string}
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_nt'   => ['required', 'string', 'max:10'],
            'ngay_tg' => ['required', 'date'],
            'ty_gia'  => ['required', 'numeric'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ]);
    }
}
