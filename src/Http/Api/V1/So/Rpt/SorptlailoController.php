<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\So\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\So\Rpt\SorptlailoResource;
use Diepxuan\Catalog\Queries\So\Rpt\SorptlailoQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO LÃI LỖ THEO HỢP ĐỒNG — **READ-ONLY**, đối xứng 1-1 với web
 * `So\Rpt\Sorptlailo` (extends `AbstractReport`).
 *
 * | Web                          | API                                  |
 * |------------------------------|--------------------------------------|
 * | `So\Rpt\Sorptlailo`          | `Api\V1\So\Rpt\SorptlailoController` |
 * | route `so.rpt.sorptlailo`    | route `api.v1.so.rpt.sorptlailo`     |
 * | uri `/simba/so/rpt/sorptlailo` | uri `/api/v1/so/rpt/sorptlailo`   |
 * | Cùng gọi `Queries\So\Rpt\SorptlailoQuery`                            |
 *
 * ## 2 MÀN DÙNG 2 SP KHÁC NHAU
 *
 * | Menu | Route | SP | rows |
 * |---|---|---|---:|
 * | `06.20.47` | `so.rpt.sorptlailo062047` | `asSORptLaiLoHopDong` (chi tiết) | **3** |
 * | `06.20.89` | `so.rpt.sorptlailo062089` | `asSORptLaiLoHopDong02` (tổng hợp) | **1** |
 *
 * Controller base dùng SP chi tiết (`list()`). 2 alias controller
 * (`Sorptlailo062047Controller`, `Sorptlailo062089Controller`) override
 * `rows()` để chọn SP tương ứng.
 *
 * ## ⚠️ BUG ĐÃ FIX: wrapper thiếu 10 tham số (task 459)
 *
 * `AsSORptLaiLoHopDong::call()` trước chỉ truyền `pMa_cty` → luôn 0 dòng.
 * Query này truyền đủ 11 tham số (6 tham số TK để rỗng như web).
 *
 * Endpoint:
 * - GET /api/v1/so/rpt/sorptlailo   danh sách (5 tham số lọc)
 */
class SorptlailoController
{
    /**
     * Các dòng báo cáo — subclass override để chọn SP (chi tiết / tổng hợp).
     *
     * @return \Illuminate\Support\Collection<int, object>
     */
    protected function rows(SorptlailoQuery $query, Request $request): \Illuminate\Support\Collection
    {
        return $query->list(
            $this->stringOrNull($request->query('ngay1')),
            $this->stringOrNull($request->query('ngay2')),
            $this->stringOrNull($request->query('ma_hd')),
            $this->stringOrNull($request->query('ma_kh')),
            $this->stringOrNull($request->query('ma_cty')),
        );
    }

    /**
     * GET /api/v1/so/rpt/sorptlailo
     */
    public function index(Request $request, SorptlailoQuery $query): JsonResponse
    {
        $request->validate([
            'ngay1'  => ['nullable', 'date'],
            'ngay2'  => ['nullable', 'date'],
            'ma_hd'  => ['nullable', 'string', 'max:20'],
            'ma_kh'  => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $this->rows($query, $request);

        return response()->json([
            'data'    => SorptlailoResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total' => $rows->count(),
            ],
        ]);
    }

    protected function stringOrNull(mixed $value): ?string
    {
        return \is_string($value) && '' !== $value ? $value : null;
    }
}
