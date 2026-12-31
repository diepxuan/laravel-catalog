<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Vch;

use Diepxuan\Catalog\Http\Resources\V1\So\Vch\Arvchar4DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\So\Vch\Arvchar4Resource;
use Diepxuan\Catalog\Queries\So\Vch\Arvchar4Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API PHIẾU BÙ TRỪ CÔNG NỢ `ARVchAR4` — READ-ONLY, đối xứng web `So\Vch\Arvchar4` (task 508).
 *
 * Master-detail 3 endpoint; SP `asARFilt4`/`asSOGetCT1`. Cty 001: 0 dòng.
 */
class Arvchar4Controller
{
    public const SUB_RESOURCES = ['details' => 'details'];

    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Arvchar4Query $query): JsonResponse
    {
        $validated = $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'search'   => ['nullable', 'string', 'max:100'],
            'ma_kh'    => ['nullable', 'string', 'max:20'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        $page = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);
        $rows = $query->list($validated, $validated['ma_cty'] ?? null);
        $total = $rows->count();
        $paged = $rows->slice(($page - 1) * $perPage, $perPage)->values();

        return response()->json([
            'data' => Arvchar4Resource::collection($paged)->resolve($request),
            'meta' => [
                'total' => $total,
                'per_page' => $perPage,
                'current_page' => $page,
                'last_page' => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    public function show(string $sttRec, Request $request, Arvchar4Query $query): JsonResponse|Arvchar4Resource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->findBySttRec($sttRec, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy đơn AR4 '{$sttRec}'."], 404);
        }

        return new Arvchar4Resource($row);
    }

    public function details(string $sttRec, Request $request, Arvchar4Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->details($sttRec, \is_string($maCty) ? $maCty : null);

        return response()->json([
            'data' => Arvchar4DetailResource::collection($rows)->resolve($request),
            'meta' => ['total' => $rows->count(), 'shown' => $rows->count()],
        ]);
    }
}
