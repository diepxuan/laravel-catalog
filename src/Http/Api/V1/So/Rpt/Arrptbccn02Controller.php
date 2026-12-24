<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Rpt;

use Diepxuan\Catalog\Http\Resources\V1\So\Rpt\Arrptbccn02Resource;
use Diepxuan\Catalog\Queries\So\Rpt\Arrptbccn02Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API BÁO CÁO `Arrptbccn02` — **READ-ONLY**, đối xứng 1-1 với web
 * `So\Rpt\Arrptbccn02` (extends `AbstractReport`).
 *
 * | Web                       | API                                  |
 * |---------------------------|--------------------------------------|
 * | `So\Rpt\Arrptbccn02`       | `Api\V1\So\Rpt\Arrptbccn02Controller` |
 * | route `so.rpt.arrptbccn02` | route `api.v1.so.rpt.arrptbccn02` |
 * | Cùng gọi `Queries\So\Rpt\Arrptbccn02Query`                                |
 *
 * ## Tham số lọc
 *
 * Xem `Arrptbccn02Query` — map query → SP `AsARRptBCCN02`.
 *
 * ## Trả cột động (`rows` + `columns`)
 *
 * Báo cáo trả cột từ SP — Response có `columns` để client dựng bảng động.
 *
 * Endpoint:
 * - GET /api/v1/so/rpt/arrptbccn02   danh sách (phân trang)
 */
class Arrptbccn02Controller
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/so/rpt/arrptbccn02
     */
    public function index(Request $request, Arrptbccn02Query $query): JsonResponse
    {
        $validated = $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        // Tat ca tham so loc (ngoai page/per_page) -> Query.
        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;

        $rows = $query->list($filters, $maCty);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Arrptbccn02Resource::collection($paged)->resolve($request),
            'columns' => $this->columns($rows),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    /**
     * @return list<string>
     */
    private function columns(\Illuminate\Support\Collection $rows): array
    {
        $first = $rows->first();

        if (null === $first) {
            return [];
        }

        return array_keys(\is_array($first) ? $first : get_object_vars($first));
    }
}
