<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\In\Vch;

use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin3DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin3Resource;
use Diepxuan\Catalog\Queries\In\Vch\Invchin3Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API PHIẾU XUẤT ĐIỀU CHUYỂN — **READ-ONLY**, đối xứng 1-1 với web `In\Vch\Invchin3`.
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `In\Vch\Invchin3`          | `Api\V1\In\Vch\Invchin3Controller`   |
 * | route `in.vch.invchin3`    | route `api.v1.in.vch.invchin3`       |
 * | uri `/simba/in/vch/invchin3` | uri `/api/v1/in/vch/invchin3`     |
 * | Cùng gọi `Queries\In\Vch\Invchin3Query`                              |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web chỉ hiển thị danh sách + chọn một phiếu xem chi tiết, không có nút
 * thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## ⚠️ BẮT BUỘC PHÂN TRANG — 22.898 dòng, SP mất 22,6 giây
 *
 * `asINFilt3` trả **22.898 dòng** (bảng `InPh3` 22.904 dòng). Web chỉ hiển thị
 * **300 dòng đầu**. API **bắt buộc** `?page=&per_page=` (mặc định 50, tối đa
 * 200 — quy ước README §6).
 *
 * ## Master-detail — 3 endpoint
 *
 * | Method | Endpoint | Nội dung |
 * |---|---|---|
 * | GET | `/api/v1/in/vch/invchin3` | danh sách (**phân trang**) |
 * | GET | `/api/v1/in/vch/invchin3/{stt_rec}` | header chi tiết |
 * | GET | `/api/v1/in/vch/invchin3/{stt_rec}/details` | dòng chi tiết |
 *
 * ## ⚠️ `asINFilt3` nhận SQL WHERE fragment — KHÔNG truyền thô
 *
 * Query tự dựng WHERE và escape quote giống web. Xem `Invchin3Query`.
 */
final class Invchin3Controller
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
     * GET /api/v1/in/vch/invchin3
     */
    public function index(Request $request, Invchin3Query $query): JsonResponse
    {
        $validated = $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'search'   => ['nullable', 'string', 'max:100'],
            'ma_kh'    => ['nullable', 'string', 'max:20'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        $page    = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);

        $rows = $query->list(
            $validated['search'] ?? null,
            $validated['ma_kh'] ?? null,
            $validated['ma_cty'] ?? null,
        );

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Invchin3Resource::collection($paged)->resolve($request),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    /**
     * GET /api/v1/in/vch/invchin3/{stt_rec}
     */
    public function show(string $sttRec, Request $request, Invchin3Query $query): JsonResponse|Invchin3Resource
    {
        $maCty = $request->query('ma_cty');

        $row = $query->findBySttRec(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy phiếu xuất điều chuyển '{$sttRec}'.",
            ], 404);
        }

        return new Invchin3Resource($row);
    }

    /**
     * GET /api/v1/in/vch/invchin3/{stt_rec}/details
     */
    public function details(string $sttRec, Request $request, Invchin3Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        $rows = $query->details(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        // Web cat 300 dong dau (du lieu len toi 714.435 dong).
        $total  = $rows->count();
        $paged  = $rows->slice(0, Invchin3Query::WEB_SLICE)->values();

        return response()->json([
            'data' => Invchin3DetailResource::collection($paged)->resolve($request),
            'meta' => [
                'total' => $total,
                'shown' => $paged->count(),
            ],
        ]);
    }
}
