<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\So\Vch;

use Diepxuan\Catalog\Http\Resources\V1\So\Vch\Sovchso4DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\So\Vch\Sovchso4Resource;
use Diepxuan\Catalog\Queries\So\Vch\Sovchso4Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API PHIẾU NHẬP HÀNG BÁN BỊ TRẢ LẠI — **READ-ONLY**, đối xứng 1-1 với web
 * `So\Vch\Sovchso4`.
 *
 * | Web                       | API                                  |
 * |---------------------------|--------------------------------------|
 * | `So\Vch\Sovchso4`         | `Api\V1\So\Vch\Sovchso4Controller`   |
 * | route `so.vch.sovchso4`   | route `api.v1.so.vch.sovchso4`       |
 * | uri `/simba/so/vch/sovchso4` | uri `/api/v1/so/vch/sovchso4`     |
 * | Cùng gọi `Queries\So\Vch\Sovchso4Query`                              |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web chỉ hiển thị danh sách + chọn một phiếu xem chi tiết, không nút
 * thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## ⚠️ BẮT BUỘC PHÂN TRANG — 4.127 dòng
 *
 * `asSoFilt4` trả **4.127 dòng** / 64 cột. API **bắt buộc** `?page=&per_page=`
 * (mặc định 50, tối đa 200 — README §6).
 *
 * ## Tìm kiếm nâng cao (Task 596)
 *
 * 16 tiêu chí: header `ngay_ct1/2`, `so_ct1/2`, `so_tien1/2`, `ma_kh`, `ma_httt`,
 * `nguoi_gd`, `dien_giai` (SOPH4) + chi tiết `ma_lo`, `tk_tl`, `tk_gv`, `ma_nvkd`,
 * `ma_vt`, `ma_hd`, `ma_kho`, `tk_vt`, `ma_bp` (SOCT4). Query dựng `pKeyPh`/`pKeyCt`
 * bằng `escape()` (không raw client WHERE).
 *
 * ## Master-detail — 3 endpoint
 *
 * | Method | Endpoint | Nội dung |
 * |---|---|---|
 * | GET | `/api/v1/so/vch/sovchso4` | danh sách (**phân trang**) |
 * | GET | `/api/v1/so/vch/sovchso4/{stt_rec}` | header chi tiết |
 * | GET | `/api/v1/so/vch/sovchso4/{stt_rec}/details` | dòng chi tiết |
 *
 * ## ⚠️ `asSoFilt4` nhận SQL WHERE fragment — KHÔNG truyền thô
 *
 * Query tự dựng WHERE + escape quote giống web. Xem `Sovchso4Query`.
 */
class Sovchso4Controller
{
    /** Số dòng mặc định mỗi trang (quy ước docs/api/README.md §6). */
    private const PER_PAGE_DEFAULT = 50;

    /** Số dòng tối đa mỗi trang. */
    private const PER_PAGE_MAX = 200;

    /** Sub-resource: sinh route `GET .../{id}/details` tự động. */
    public const SUB_RESOURCES = [
        'details' => 'details',
    ];

    /**
     * GET /api/v1/so/vch/sovchso4
     */
    public function index(Request $request, Sovchso4Query $query): JsonResponse
    {
        $validated = $request->validate([
            'page'      => ['nullable', 'integer', 'min:1'],
            'per_page'  => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'search'    => ['nullable', 'string', 'max:100'],
            'ma_kh'     => ['nullable', 'string', 'max:20'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
            // Task 596 — 16 tiêu chí tìm kiếm nâng cao (frmSoVchSO4Find).
            'ngay_ct1'  => ['nullable', 'date'],
            'ngay_ct2'  => ['nullable', 'date', 'after_or_equal:ngay_ct1'],
            'so_ct1'    => ['nullable', 'string', 'max:20'],
            'so_ct2'    => ['nullable', 'string', 'max:20'],
            'so_tien1'  => ['nullable', 'numeric'],
            'so_tien2'  => ['nullable', 'numeric'],
            'ma_httt'   => ['nullable', 'string', 'max:20'],
            'nguoi_gd'  => ['nullable', 'string', 'max:50'],
            'dien_giai' => ['nullable', 'string', 'max:255'],
            'ma_lo'     => ['nullable', 'string', 'max:20'],
            'tk_tl'     => ['nullable', 'string', 'max:20'],
            'tk_gv'     => ['nullable', 'string', 'max:20'],
            'ma_nvkd'   => ['nullable', 'string', 'max:20'],
            'ma_vt'     => ['nullable', 'string', 'max:20'],
            'ma_hd'     => ['nullable', 'string', 'max:20'],
            'ma_kho'    => ['nullable', 'string', 'max:20'],
            'tk_vt'     => ['nullable', 'string', 'max:20'],
            'ma_bp'     => ['nullable', 'string', 'max:20'],
        ]);

        $page    = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);

        $rows = $query->list($validated);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data' => Sovchso4Resource::collection($paged)->resolve($request),
            'meta' => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    /**
     * GET /api/v1/so/vch/sovchso4/{stt_rec}
     */
    public function show(string $sttRec, Request $request, Sovchso4Query $query): JsonResponse|Sovchso4Resource
    {
        $maCty = $request->query('ma_cty');

        $row = $query->findBySttRec(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy phiếu nhập hàng bán trả lại '{$sttRec}'.",
            ], 404);
        }

        return new Sovchso4Resource($row);
    }

    /**
     * GET /api/v1/so/vch/sovchso4/{stt_rec}/details
     */
    public function details(string $sttRec, Request $request, Sovchso4Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        $rows = $query->details(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        return response()->json([
            'data' => Sovchso4DetailResource::collection($rows)->resolve($request),
            'meta' => [
                'total' => $rows->count(),
                'shown' => $rows->count(),
            ],
        ]);
    }
}
