<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\Povchpo6DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\Povchpo6Resource;
use Diepxuan\Catalog\Queries\Po\Vch\Povchpo6Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API HOÁ ĐƠN MUA DỊCH VỤ `POVchPO6` — READ-ONLY (task 506).
 * Master-detail 3 endpoint; SP `asPOFilt6`/`asPOGetCT6`.
 */
class Povchpo6Controller
{
    public const SUB_RESOURCES = ['details' => 'details'];

    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Povchpo6Query $query): JsonResponse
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
            'data' => Povchpo6Resource::collection($paged)->resolve($request),
            'meta' => ['total' => $total, 'per_page' => $perPage, 'current_page' => $page, 'last_page' => (int) max(1, ceil($total / $perPage))],
        ]);
    }

    public function show(string $sttRec, Request $request, Povchpo6Query $query): JsonResponse|Povchpo6Resource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->findBySttRec($sttRec, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy PO6 '{$sttRec}'."], 404);
        }

        return new Povchpo6Resource($row);
    }

    public function details(string $sttRec, Request $request, Povchpo6Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->details($sttRec, \is_string($maCty) ? $maCty : null);

        return response()->json([
            'data' => Povchpo6DetailResource::collection($rows)->resolve($request),
            'meta' => ['total' => $rows->count(), 'shown' => $rows->count()],
        ]);
    }
}
