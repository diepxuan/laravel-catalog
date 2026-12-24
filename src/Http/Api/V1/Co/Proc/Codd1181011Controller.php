<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Co\Proc;

use Diepxuan\Catalog\Http\Resources\V1\Co\Proc\Codd1181011Resource;
use Diepxuan\Catalog\Queries\Co\Proc\Codd1181011Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **ĐỊNH MỨC CHI TIẾT** `CoDD1` — **READ-ONLY**, đối xứng 1-1 với web
 * `Co\Proc\Codd1181011` (extends `Co\Proc\Codd1`).
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Co\Proc\Codd1181011`    | `Api\V1\Co\Proc\Codd1181011Controller` |
 * | route `co.proc.codd1181011` | route `api.v1.co.proc.codd1181011` |
 * | Cùng gọi `Queries\Co\Proc\Codd1181011Query`                              |
 *
 * ## 4 bộ lọc (giống web)
 *
 * `nam`, `thang`, `ma_spct`, `tk`, `ma_cty`.
 *
 * ## Chỉ đọc
 *
 * Web chỉ có bảng + ô lọc (`wire:model.live`), không có nút thêm/sửa/xoá.
 *
 * Endpoint:
 * - GET /api/v1/co/proc/codd1181011   danh sách (phân trang)
 */
final class Codd1181011Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/co/proc/codd1181011
     */
    public function index(Request $request, Codd1181011Query $query): JsonResponse
    {
        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;

        $rows = $query->list($filters, $maCty);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Codd1181011Resource::collection($paged)->resolve($request),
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
