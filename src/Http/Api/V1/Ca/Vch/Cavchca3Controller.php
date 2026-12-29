<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Vch\Cavchca3DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Ca\Vch\Cavchca3Resource;
use Diepxuan\Catalog\Queries\Ca\Vch\Cavchca3Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **BÁO CÓ** `CAVchCA3` — READ-ONLY, đối xứng web `Ca\Vch\Cavchca3`
 * (menu `04.10.06`).
 *
 * | Web                    | API                                  |
 * |------------------------|--------------------------------------|
 * | `Ca\Vch\Cavchca3`      | `Api\V1\Ca\Vch\Cavchca3Controller`    |
 * | route `ca.vch.cavchca3` | route `api.v1.ca.vch.cavchca3`       |
 * | Cùng gọi `Queries\Ca\Vch\Cavchca3Query` (asGLRptNKC03 + CaCt1) |
 *
 * Task 611: lưới danh sách bỏ 2 cột sai `tk_no`/`tk_du`; chi tiết phiếu ở
 * `CACT1` (model `CaCt1`) → sub-resource `details`.
 *
 * Endpoint:
 * - GET /api/v1/ca/vch/cavchca3
 * - GET /api/v1/ca/vch/cavchca3/{stt_rec}/details
 */
class Cavchca3Controller
{
    public const SUB_RESOURCES = ['details' => 'details'];

    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Cavchca3Query $query): JsonResponse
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
            'data'    => Cavchca3Resource::collection($paged)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    public function details(string $sttRec, Request $request, Cavchca3Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->details($sttRec, \is_string($maCty) ? $maCty : null);

        return response()->json([
            'data' => Cavchca3DetailResource::collection($rows)->resolve($request),
            'meta' => ['total' => $rows->count()],
        ]);
    }
}
