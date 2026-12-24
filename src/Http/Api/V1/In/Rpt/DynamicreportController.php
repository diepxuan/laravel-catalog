<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\In\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\In\Rpt\DynamicreportResource;
use Diepxuan\Catalog\Queries\In\Rpt\DynamicreportQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BẢNG GIÁ TRUNG BÌNH — **READ-ONLY**, đối xứng 1-1 với web
 * `In\Rpt\Dynamicreport` (extends `AbstractReport`).
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `In\Rpt\Dynamicreport`     | `Api\V1\In\Rpt\DynamicreportController`|
 * | route `in.rpt.dynamicreport` | route `api.v1.in.rpt.dynamicreport`  |
 * | uri `/simba/in/rpt/dynamicreport` | uri `/api/v1/in/rpt/dynamicreport` |
 * | Cùng gọi `Queries\In\Rpt\DynamicreportQuery`                         |
 *
 * ## ⚠️ BẮT BUỘC PHÂN TRANG — 16.855 dòng
 *
 * `asINRptBangGiaTB` trả **16.855 dòng** / 5 cột (cty 001, kỳ 2026). API bắt
 * buộc `?page=&per_page=` (mặc định 50, tối đa 200 — README §6).
 *
 * ## 5 tham số lọc
 *
 * | Query | SP | Ý nghĩa |
 * |---|---|---|
 * | `?ngay1=` | `pNgay1` | ngày đầu kỳ |
 * | `?ngay2=` | `pNgay2` | ngày cuối kỳ |
 * | `?ma_kho=` | `pMa_kho` | mã kho |
 * | `?ma_vt=` | `pMa_vt` | mã vật tư |
 *
 * ## Tên class `Dynamicreport`
 *
 * Menu dùng DLL `DynamicReport`, nhưng `sysReportInfo` map menuid `14.20.56`
 * → SP `asINRptBangGiaTB`.
 *
 * Endpoint:
 * - GET /api/v1/in/rpt/dynamicreport   danh sách (**phân trang**)
 */
final class DynamicreportController
{
    /** Số dòng mặc định mỗi trang (quy ước docs/api/README.md §6). */
    private const PER_PAGE_DEFAULT = 50;

    /** Số dòng tối đa mỗi trang. */
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/in/rpt/dynamicreport
     */
    public function index(Request $request, DynamicreportQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'ngay1'    => ['nullable', 'date'],
            'ngay2'    => ['nullable', 'date'],
            'ma_kho'   => ['nullable', 'string', 'max:20'],
            'ma_vt'    => ['nullable', 'string', 'max:20'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        $page    = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);

        $rows = $query->list(
            $validated['ngay1'] ?? null,
            $validated['ngay2'] ?? null,
            $validated['ma_kho'] ?? null,
            $validated['ma_vt'] ?? null,
            $validated['ma_cty'] ?? null,
        );

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => DynamicreportResource::collection($paged)->resolve($request),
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
