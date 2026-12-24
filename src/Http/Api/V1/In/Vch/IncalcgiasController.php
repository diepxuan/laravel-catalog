<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Vch;

use Diepxuan\Catalog\Http\Resources\V1\In\Vch\IncalcgiasResource;
use Diepxuan\Catalog\Queries\In\Vch\IncalcgiasQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **TÍNH GIÁ** module IN — **READ-ONLY**, đối xứng 1-1 với web
 * `In\Vch\Incalcgias` (3 menu cùng bảng `sysCalcInfo`).
 *
 * | Web                   | API                                    |
 * |-----------------------|----------------------------------------|
 * | `In\Vch\Incalcgias`   | `Api\V1\In\Vch\IncalcgiasController`    |
 * | route `in.vch.incalcgias` | route `api.v1.in.vch.incalcgias`    |
 * | Cùng gọi `Queries\In\Vch\IncalcgiasQuery`                                 |
 *
 * ## 3 menu IN
 *
 * | Menu | Route | SP | Mô tả |
 * |---|---|---|---|
 * | `14.10.26` | `in.vch.incalgiatb` | `asINCalGiaTB` | Tính giá trung bình tháng |
 * | `14.10.29` | `in.vch.incalgiabqdd` | `asINCalGiabqdd` | Tính giá bình quân di động |
 * | `14.10.32` | `in.vch.incalgiantxt` | `asInCalGiaFIFO` | Tính giá nhập trước xuất trước |
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * 3 SP tính giá đều **INSERT/UPDATE** → màn hình chỉ hiển thị metadata
 * `sysCalcInfo`, chưa gắn nút gọi. API chỉ đọc.
 *
 * Endpoint:
 * - GET /api/v1/in/vch/incalcgias?menu_id=14.10.26
 */
class IncalcgiasController
{
    private const PER_PAGE_DEFAULT = 50;

    /**
     * MENU_ID cho route này — subclass override.
     */
    protected function menuId(): string
    {
        return IncalcgiasQuery::MENU_ID;
    }

    /**
     * GET /api/v1/in/vch/incalcgias
     */
    public function index(Request $request, IncalcgiasQuery $query): JsonResponse
    {
        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $menuId  = isset($filters['menu_id']) && \is_string($filters['menu_id'])
            ? $filters['menu_id']
            : $this->menuId();

        $rows = $query->list($menuId);

        return response()->json([
            'data'    => IncalcgiasResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total'        => $rows->count(),
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($rows->count() / $perPage)),
                'menu_id'      => $menuId,
            ],
        ]);
    }
}
