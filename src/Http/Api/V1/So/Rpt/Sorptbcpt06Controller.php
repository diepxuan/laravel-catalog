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

use Diepxuan\Catalog\Http\Resources\V1\So\Rpt\Sorptbcpt06Resource;
use Diepxuan\Catalog\Queries\So\Rpt\Sorptbcpt06Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO CÁO BÁN HÀNG THEO HAI CHỈ TIÊU — **READ-ONLY**, đối xứng 1-1 với web
 * `So\Rpt\Sorptbcpt06` (extends `AbstractReport`).
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `So\Rpt\Sorptbcpt06`       | `Api\V1\So\Rpt\Sorptbcpt06Controller`|
 * | route `so.rpt.sorptbcpt06` | route `api.v1.so.rpt.sorptbcpt06`     |
 * | uri `/simba/so/rpt/sorptbcpt06` | uri `/api/v1/so/rpt/sorptbcpt06` |
 * | Cùng gọi `Queries\So\Rpt\Sorptbcpt06Query`                           |
 *
 * ## ⚠️ BẮT BUỘC PHÂN TRANG — SP trả 7.205 dòng
 *
 * `asSORptBCPT06` (26 params) trả **7.205 dòng** khi gọi trực tiếp. Web hiển thị
 * **505 dòng** (nhóm/lọc theo `pGroup`/`pDetail`). API bắt buộc `?page=&per_page=`
 * (mặc định 50, tối đa 200 — README §6).
 *
 * ## 26 THAM SỐ LỌC — API nhận các bộ lọc chính
 *
 * `ngay1`, `ngay2`, `ma_kh`, `ma_nhkh`, `ma_plkh1..3`, `ma_bp`, `ma_nvkd`,
 * `ma_hd`, `ma_nhhd`, `ma_plvt1..3`, `ma_htt`, `ma_kho`, `ma_vt`, `ma_nhvt`,
 * `hang_ban`, `khuyen_mai`, `tra_ck`, `tra_lai`, `ma_nt`, `group`, `detail`,
 * `ma_cty`.
 *
 * Endpoint:
 * - GET /api/v1/so/rpt/sorptbcpt06   danh sách (**phân trang**)
 */
final class Sorptbcpt06Controller
{
    /** Số dòng mặc định mỗi trang. */
    private const PER_PAGE_DEFAULT = 50;

    /** Số dòng tối đa mỗi trang. */
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/so/rpt/sorptbcpt06
     */
    public function index(Request $request, Sorptbcpt06Query $query): JsonResponse
    {
        $validated = $request->validate([
            'page'       => ['nullable', 'integer', 'min:1'],
            'per_page'   => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'ngay1'      => ['nullable', 'date'],
            'ngay2'      => ['nullable', 'date'],
            'ma_kh'      => ['nullable', 'string', 'max:20'],
            'ma_nhkh'    => ['nullable', 'string', 'max:20'],
            'ma_plkh1'   => ['nullable', 'string', 'max:20'],
            'ma_plkh2'   => ['nullable', 'string', 'max:20'],
            'ma_plkh3'   => ['nullable', 'string', 'max:20'],
            'ma_bp'      => ['nullable', 'string', 'max:20'],
            'ma_nvkd'    => ['nullable', 'string', 'max:20'],
            'ma_hd'      => ['nullable', 'string', 'max:20'],
            'ma_nhhd'    => ['nullable', 'string', 'max:20'],
            'ma_plvt1'   => ['nullable', 'string', 'max:20'],
            'ma_plvt2'   => ['nullable', 'string', 'max:20'],
            'ma_plvt3'   => ['nullable', 'string', 'max:20'],
            'ma_htt'     => ['nullable', 'string', 'max:20'],
            'ma_kho'     => ['nullable', 'string', 'max:20'],
            'ma_vt'      => ['nullable', 'string', 'max:20'],
            'ma_nhvt'    => ['nullable', 'string', 'max:20'],
            'hang_ban'   => ['nullable', 'integer', 'min:0', 'max:1'],
            'khuyen_mai' => ['nullable', 'integer', 'min:0', 'max:1'],
            'tra_ck'     => ['nullable', 'integer', 'min:0', 'max:1'],
            'tra_lai'    => ['nullable', 'integer', 'min:0', 'max:1'],
            'ma_nt'      => ['nullable', 'string', 'max:3'],
            'group'      => ['nullable', 'string', 'max:20'],
            'detail'     => ['nullable', 'string', 'max:20'],
            'ma_cty'     => ['nullable', 'string', 'max:3'],
        ]);

        $page    = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);

        // Bo cac tham so dieu khien phan trang khoi bo loc SP.
        unset($validated['page'], $validated['per_page']);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Sorptbcpt06Resource::collection($paged)->resolve($request),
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
