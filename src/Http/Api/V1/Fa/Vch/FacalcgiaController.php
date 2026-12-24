<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Vch\FacalcgiaResource;
use Diepxuan\Catalog\Queries\Fa\Vch\FacalcgiaQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **TÍNH TOÁN & PHÂN BỔ** — **READ-ONLY**, đối xứng 1-1 với web
 * `Fa\Vch\Facalcgia` (8 menu cùng bảng `sysCalcInfo`).
 *
 * | Web                  | API                                     |
 * |----------------------|-----------------------------------------|
 * | `Fa\Vch\Facalcgia`   | `Api\V1\Fa\Vch\FacalcgiaController`    |
 * | route `fa.vch.facalcgia` | route `api.v1.fa.vch.facalcgia`      |
 * | Cùng gọi `Queries\Fa\Vch\FacalcgiaQuery`                                 |
 *
 * ## 8 menu — CHỌN BẰNG `?menu_id=`
 *
 * | Menu | Route | SP | Mô tả |
 * |---|---|---|---|
 * | `20.10.23` | `fa.vch.facalkhts` | `asFaCalDepreciation` | Tính khấu hao TSCĐ |
 * | `20.10.29` | `fa.vch.fadelkhts` | `asFaDelDepreciation` | Xoá khấu hao TSCĐ |
 * | `20.10.35` | `fa.vch.fapostts2gl` | `asFAPost2GlCt` | Phân bổ khấu hao TSCĐ |
 * | `20.10.38` | `fa.vch.fadelts2gl` | `asFADelPostGlCt` | Xoá phân bổ khấu hao TSCĐ |
 * | `20.15.08` | `fa.vch.fapostcc2gl` | `asFaCcCalDepreciation` | Phân bổ CCDC |
 * | `20.15.11` | `fa.vch.fadelcc2gl` | `asFADelPostCc2GlCt` | Xoá phân bổ CCDC |
 * | `17.15.05` | `co.vch.copostcptt2gl171505` | `asCoCpCalDepreciation` | Phân bổ CP trả trước |
 * | `17.15.11` | `co.vch.codelpostcp2gl171511` | `asCODelPostCp2GlCt` | Xoá phân bổ CP trả trước |
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * Toàn bộ 8 SP đều **INSERT/UPDATE** (tính khấu hao / phân bổ ghi sổ cái) →
 * màn hình chỉ hiển thị metadata `sysCalcInfo`, chưa gắn nút gọi. API chỉ đọc.
 *
 * Endpoint:
 * - GET /api/v1/fa/vch/facalcgia?menu_id=20.10.23
 */
class FacalcgiaController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * MENU_ID cho route này — subclass override.
     */
    protected function menuId(): string
    {
        return FacalcgiaQuery::MENU_ID;
    }

    /**
     * GET /api/v1/{mod}/vch/{slug}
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

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => FacalcgiaResource::collection($paged)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
                'menu_id'      => $menuId,
            ],
        ]);
    }
}
