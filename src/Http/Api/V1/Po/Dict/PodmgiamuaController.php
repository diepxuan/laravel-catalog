<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Po\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Po\Dict\PodmgiamuaResource;
use Diepxuan\Catalog\Queries\Po\Dict\PodmgiamuaQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

/**
 * API danh mục GIÁ MUA — đối xứng 1-1 với web `Po\Dict\Podmgiamua`.
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `Po\Dict\Podmgiamua`       | `Api\V1\Po\Dict\PodmgiamuaController`|
 * | route `po.dict.podmgiamua` | route `api.v1.po.dict.podmgiamua`    |
 * | uri `/simba/po/dict/podmgiamua` | uri `/api/v1/po/dict/podmgiamua` |
 * | Cùng gọi `Queries\Po\Dict\PodmgiamuaQuery`                            |
 *
 * ## KHOÁ CHÍNH 4 CỘT → URL dạng `{ma_vt}::{ngay_ad}::{ma_nt}`
 *
 * ```
 * GET    /api/v1/po/dict/podmgiamua/EBGP1620::2026-01-01::VND
 * PUT    /api/v1/po/dict/podmgiamua/EBGP1620::2026-01-01::VND
 * DELETE /api/v1/po/dict/podmgiamua/EBGP1620::2026-01-01::VND
 * ```
 *
 * Dấu `::` chọn thay `-` vì `ngay_ad` có chứa `-` (`2026-01-01`).
 * Response có field `key` dùng lại trực tiếp.
 *
 * ## HIỆU NĂNG — bảng ~13.849 dòng
 *
 * `asPOGetDmGiaMua` chỉ nhận `pMa_cty` (không search) → tải toàn bộ. API có
 * filter `?search=` (ma_vt/ten_vt) + `?ma_nt=` và **bắt buộc phân trang**:
 * `?page=1&per_page=50` (mặc định 50, tối đa 200 — quy ước README §6).
 *
 * Endpoint:
 * - GET    /api/v1/po/dict/podmgiamua          danh sách (PHÂN TRANG: ?page=1&per_page=50, ?search=, ?ma_nt=)
 * - POST   /api/v1/po/dict/podmgiamua          tạo mới
 * - GET    /api/v1/po/dict/podmgiamua/{key}    chi tiết
 * - PUT    /api/v1/po/dict/podmgiamua/{key}    cập nhật
 * - DELETE /api/v1/po/dict/podmgiamua/{key}    xoá
 */
final class PodmgiamuaController
{
    /** Số dòng mặc định mỗi trang (quy ước docs/api/README.md §6). */
    private const PER_PAGE_DEFAULT = 50;

    /** Số dòng tối đa mỗi trang. */
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/po/dict/podmgiamua
     *
     * BẮT BUỘC phân trang: bảng có ~13.858 dòng, `asPOGetDmGiaMua` không cho
     * lọc phía SQL (chỉ nhận `pMa_cty`) nên phải cắt trang phía PHP.
     *
     * Query: `?page=1&per_page=50&search=&ma_nt=` — `per_page` tối đa 200.
     */
    public function index(Request $request, PodmgiamuaQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'search'   => ['nullable', 'string', 'max:100'],
            'ma_nt'    => ['nullable', 'string', 'max:3'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        $page    = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);

        $rows = $query->list(
            $validated['search'] ?? null,
            $validated['ma_nt'] ?? null,
            $validated['ma_cty'] ?? null,
        );

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return PodmgiamuaResource::collection($paged)->additional([
            'meta' => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    /**
     * GET /api/v1/po/dict/podmgiamua/{key}
     */
    public function show(string $key, PodmgiamuaQuery $query): JsonResponse|PodmgiamuaResource
    {
        try {
            [$maVt, $ngayAd, $maNt] = $this->parseKey($key);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        $row = $query->findByKey($maVt, $ngayAd, $maNt);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy giá mua {$key}.",
            ], 404);
        }

        return new PodmgiamuaResource($row);
    }

    /**
     * POST /api/v1/po/dict/podmgiamua
     */
    public function store(Request $request, PodmgiamuaQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, true);

        try {
            $result = $query->create(
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể tạo giá mua cho vật tư '{$result['ma_vt']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByKey(
            (string) $data['ma_vt'],
            (string) $data['ngay_ad'],
            (string) $data['ma_nt'],
            $data['ma_cty'] ?? null,
        );

        return (new PodmgiamuaResource($row))->response()->setStatusCode(201);
    }

    /**
     * PUT /api/v1/po/dict/podmgiamua/{key}
     */
    public function update(Request $request, string $key, PodmgiamuaQuery $query): JsonResponse
    {
        try {
            [$maVt, $ngayAd, $maNt] = $this->parseKey($key);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        $data = $this->validatePayload($request, false);

        try {
            $result = $query->update(
                $maVt,
                $ngayAd,
                $maNt,
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể cập nhật giá mua {$key}.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByKey($maVt, $ngayAd, $maNt, $data['ma_cty'] ?? null);

        return (new PodmgiamuaResource($row))->response();
    }

    /**
     * DELETE /api/v1/po/dict/podmgiamua/{key}
     */
    public function destroy(string $key, PodmgiamuaQuery $query): JsonResponse
    {
        try {
            [$maVt, $ngayAd, $maNt] = $this->parseKey($key);
            $query->delete($maVt, $ngayAd, $maNt);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá giá mua {$key}."]);
    }

    /**
     * Tách `{ma_vt}::{ngay_ad}::{ma_nt}`.
     *
     * Dùng `::` vì `ngay_ad` có chứa `-` (`2026-01-01`) — dùng `-` sẽ không
     * tách được. Phải đúng 3 phần.
     *
     * @throws InvalidArgumentException
     *
     * @return array{0:string, 1:string, 2:string}
     */
    private function parseKey(string $key): array
    {
        // KHONG trim ca key lan ma_vt: dữ liệu thật có mã kèm space đầu
        // (vd ' BO CNHEEVERON'). Chi trim phan ngay_ad va ma_nt.
        $parts = explode(PodmgiamuaQuery::KEY_SEPARATOR, $key);

        if (3 !== \count($parts)) {
            throw new InvalidArgumentException(
                "Khoá '{$key}' không hợp lệ. Định dạng: {ma_vt}::{ngay_ad}::{ma_nt}, "
                . "vd 'EBGP1620::2026-01-01::VND'."
            );
        }

        $maVt   = $parts[0];
        $ngayAd = trim($parts[1]);
        $maNt   = trim($parts[2]);

        if ('' === trim($maVt) || '' === $ngayAd || '' === $maNt) {
            throw new InvalidArgumentException(
                "Khoá '{$key}' không hợp lệ — không được để trống thành phần nào."
            );
        }

        return [$maVt, $ngayAd, $maNt];
    }

    /**
     * Validate payload tạo/sửa.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'gia_nt0' => ['nullable', 'numeric'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ];

        if ($isCreate) {
            // Ca 3 thanh phan khoa chinh -> bat buoc khi tao.
            $rules['ma_vt']   = ['required', 'string', 'max:20'];
            $rules['ngay_ad'] = ['required', 'date'];
            $rules['ma_nt']   = ['required', 'string', 'max:3'];
        }

        return $request->validate($rules);
    }
}
