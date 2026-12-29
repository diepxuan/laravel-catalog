<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Vch\Cavchca4DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Ca\Vch\Cavchca4Resource;
use Diepxuan\Catalog\Queries\Ca\Vch\Cavchca4Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **CAVchCA4 — Báo nợ** — **READ-ONLY** (danh sách), đối xứng web
 * `Ca\Vch\Cavchca4`.
 *
 * | Web                      | API                                 |
 * |--------------------------|-------------------------------------|
 * | `Ca\Vch\Cavchca4`        | `Api\V1\Ca\Vch\Cavchca4Controller`  |
 * | route `ca.vch.cavchca4`  | route `api.v1.ca.vch.cavchca4`      |
 * | Cùng gọi `Queries\Ca\Vch\Cavchca4Query`                                |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web component **có** nút tạo/sửa/xoá phiếu (`Cavchca4Edit` gọi SP ghi
 * `AsCAInsPH2` / `AsCAUpdPH2` / `AsCADelPH2` + `AsCAInsCT2` / `AsCADelCT2` +
 * `AsProcessCT`, guard `KhoaSo`). API **chưa mở phần ghi** — các SP ghi chưa
 * được audit payload/side-effect; mở ở task riêng (xem docs/tasks/api/030.md).
 *
 * Phần đọc dùng chung SP `asGLRptNKC03` (7 tham số như web).
 *
 * Endpoint:
 * - GET /api/v1/ca/vch/cavchca4   danh sách (phân trang)
 */
class Cavchca4Controller
{
    /** Sub-resource: GET .../{id}/details (task 610). */
    public const SUB_RESOURCES = ['details' => 'details'];

    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/ca/vch/cavchca4
     */
    public function index(Request $request, Cavchca4Query $query): JsonResponse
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
            'data'    => Cavchca4Resource::collection($paged)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    /**
     * GET /api/v1/ca/vch/cavchca4/{stt_rec}/details — chi tiết phiếu báo nợ (CACT1).
     */
    public function details(string $sttRec, Request $request, Cavchca4Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->details($sttRec, \is_string($maCty) ? $maCty : null);

        return response()->json([
            'data' => Cavchca4DetailResource::collection($rows)->resolve($request),
            'meta' => ['total' => $rows->count()],
        ]);
    }
}
