<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Vch;

use Diepxuan\Catalog\Http\Resources\V1\So\Vch\Sovchso3DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\So\Vch\Sovchso3Resource;
use Diepxuan\Catalog\Queries\So\Vch\Sovchso3Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API HOÁ ĐƠN BÁN HÀNG `SOVchSO3` — READ-ONLY, đối xứng web `So\Vch\Sovchso3`.
 *
 * Master-detail 3 endpoint; SP `asSoFilt3`/`asSOGetCT3`. Task 606: lưới chi
 * tiết 16 cột — detail dùng `AsSOGetCT3::normalizeDetail` đã đủ field.
 */
class Sovchso3Controller
{
    public const SUB_RESOURCES = [
        'details' => 'details',
    ];

    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Sovchso3Query $query): JsonResponse
    {
        $validated = $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'search'   => ['nullable', 'string', 'max:100'],
            'ma_kh'    => ['nullable', 'string', 'max:20'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        $page    = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data' => Sovchso3Resource::collection($paged)->resolve($request),
            'meta' => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    public function show(string $sttRec, Request $request, Sovchso3Query $query): JsonResponse|Sovchso3Resource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->findBySttRec($sttRec, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy hoá đơn bán hàng '{$sttRec}'."], 404);
        }

        return new Sovchso3Resource($row);
    }

    public function details(string $sttRec, Request $request, Sovchso3Query $query): AnonymousResourceCollection
    {
        $maCty = $request->query('ma_cty');

        return Sovchso3DetailResource::collection(
            $query->details($sttRec, \is_string($maCty) ? $maCty : null)
        );
    }
}
