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

use Diepxuan\Catalog\Queries\So\Rpt\SorptlailoQuery;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO **TỔNG HỢP** LÃI LỖ THEO HỢP ĐỒNG — menu `06.20.89`.
 *
 * Alias của `SorptlailoController` — **KHÁC SP**: dùng `asSORptLaiLoHopDong02`
 * (tổng hợp, 1 dòng / 14 cột) thay vì `asSORptLaiLoHopDong` (chi tiết).
 *
 * | Menu | Route | SP | rows |
 * |---|---|---|---:|
 * | `06.20.89` | `so.rpt.sorptlailo062089` | `asSORptLaiLoHopDong02` | **1** |
 */
final class Sorptlailo062089Controller extends SorptlailoController
{
    /**
     * Dùng SP tổng hợp `asSORptLaiLoHopDong02` (xem task 459).
     */
    protected function rows(SorptlailoQuery $query, Request $request): \Illuminate\Support\Collection
    {
        return $query->summary(
            $this->stringOrNull($request->query('ngay1')),
            $this->stringOrNull($request->query('ngay2')),
            $this->stringOrNull($request->query('ma_hd')),
            $this->stringOrNull($request->query('ma_kh')),
            $this->stringOrNull($request->query('ma_cty')),
        );
    }
}
