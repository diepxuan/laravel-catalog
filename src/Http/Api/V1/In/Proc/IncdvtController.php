<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\In\Proc;

use Diepxuan\Catalog\Http\Resources\V1\In\Proc\IncdvtResource;
use Diepxuan\Catalog\Queries\In\Proc\IncdvtQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **NHẬP SỐ TỒN ĐẦU KỲ** `InCdVt` — **READ-ONLY**, đối xứng 1-1 với web
 * `In\Proc\Incdvt` (menu `14.10.32`, route `in.proc.incdvt`).
 *
 * | Web                    | API                                |
 * |------------------------|------------------------------------|
 * | `In\Proc\Incdvt`       | `Api\V1\In\Proc\IncdvtController`  |
 * | route `in.proc.incdvt` | route `api.v1.in.proc.incdvt`      |
 * | Cùng đọc SP `asINGetCDVT`                                    |
 *
 * ## ⚠️ BẮT BUỘC PHÂN TRANG — SP trả **15.015 dòng**
 *
 * `asINGetCDVT` trả **15.015 dòng** (cty 001, năm 2026). Web cắt còn **500 dòng**
 * hiển thị (`slice(0, 500)`). API phân trang `?page=&per_page=` (mặc định 50,
 * tối đa 200), tổng trong `meta.total`.
 *
 * ## 5 bộ lọc
 *
 * `nam` (mặc định năm hiện tại), `ma_vt`, `ma_kho`, `ma_vitri`, `tk_vt`, `ma_cty`.
 *
 * ## Chỉ đọc
 *
 * Web component chỉ có bảng + ô lọc tìm kiếm (`search`), **không có** nút
 * thêm/sửa/xoá. API đối xứng nên chỉ có `index()`.
 *
 * Endpoint:
 * - GET /api/v1/in/proc/incdvt   danh sách (phân trang, lọc theo năm/vật tư/kho)
 */
final class IncdvtController
{
    /** Số dòng mặc định mỗi trang. */
    private const PER_PAGE_DEFAULT = 50;

    /** Số dòng tối đa mỗi trang. */
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/in/proc/incdvt
     */
    public function index(Request $request, IncdvtQuery $query): JsonResponse
    {
        $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'nam'      => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'ma_vt'    => ['nullable', 'string', 'max:20'],
            'ma_kho'   => ['nullable', 'string', 'max:20'],
            'ma_vitri' => ['nullable', 'string', 'max:20'],
            'tk_vt'    => ['nullable', 'string', 'max:20'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;

        $rows = $query->list($filters, $maCty);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => IncdvtResource::collection($paged)->resolve($request),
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
