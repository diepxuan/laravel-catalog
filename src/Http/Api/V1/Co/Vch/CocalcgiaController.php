<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Co\Vch;

use Diepxuan\Catalog\Http\Api\V1\Fa\Vch\FacalcgiaController as BaseController;
use Diepxuan\Catalog\Http\Resources\V1\Co\Vch\CocalcgiaResource;
use Diepxuan\Catalog\Http\Resources\V1\Fa\Vch\FacalcgiaResource;
use Diepxuan\Catalog\Queries\Fa\Vch\FacalcgiaQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **TÍNH TOÁN & PHÂN BỔ** module CO — **READ-ONLY**, đối xứng web
 * `Co\Vch\Cocalcgia` (2 menu cùng bảng `sysCalcInfo`).
 *
 * | Web                  | API                                  |
 * |----------------------|--------------------------------------|
 * | `Co\Vch\Cocalcgia`   | `Api\V1\Co\Vch\CocalcgiaController`  |
 * | route `co.vch.cocalcgia` | route `api.v1.co.vch.cocalcgia`   |
 *
 * ## 2 menu CO
 *
 * | Menu | Route | SP | Mô tả |
 * |---|---|---|---|
 * | `17.15.05` | `co.vch.copostcptt2gl171505` | `asCoCpCalDepreciation` | Phân bổ CP trả trước |
 * | `17.15.11` | `co.vch.codelpostcp2gl171511` | `asCODelPostCp2GlCt` | Xoá phân bổ CP trả trước |
 *
 * **READ-ONLY** — SP GHI (INSERT/UPDATE), màn hình chưa gắn nút.
 */
class CocalcgiaController extends BaseController
{
    private const PER_PAGE_DEFAULT = 50;

    /**
     * MENU_ID của module CO (base 17.15.05).
     */
    protected function menuId(): string
    {
        return '17.15.05';
    }

    /**
     * GET /api/v1/co/vch/cocalcgia
     */
    public function index(Request $request, FacalcgiaQuery $query): JsonResponse
    {
        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $menuId  = isset($filters['menu_id']) && \is_string($filters['menu_id'])
            ? $filters['menu_id']
            : $this->menuId();

        $rows = $query->list($menuId);

        return response()->json([
            'data'    => CocalcgiaResource::collection($rows)->resolve($request),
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
