<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Vch;

use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin6DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin6Resource;
use Diepxuan\Catalog\Queries\In\Vch\Invchin6Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API PHIẾU THÁO DỠ LẮP RÁP `INVchIN6` — READ-ONLY (task 104).
 * SP `asINFilt6` + `asINGetCT6D`; đối xứng web `In\Vch\Invchin6`.
 */
class Invchin6Controller
{
    public const SUB_RESOURCES = ['details' => 'details'];

    public function index(Request $request, Invchin6Query $query): JsonResponse
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'ma_kh'  => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($request->only(['search', 'ma_kh']), $request->query('ma_cty'));

        return response()->json([
            'data'    => Invchin6Resource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $sttRec, Request $request, Invchin6Query $query): JsonResponse|Invchin6Resource
    {
        $header = $query->findBySttRec($sttRec, $request->query('ma_cty'));
        if (null === $header) {
            return response()->json(['message' => "Không tìm thấy phiếu IN6 '{$sttRec}'."], 404);
        }

        return new Invchin6Resource($header);
    }

    public function details(string $sttRec, Request $request, Invchin6Query $query): JsonResponse
    {
        $rows = $query->details($sttRec, $request->query('ma_cty'));

        return response()->json([
            'data' => Invchin6DetailResource::collection($rows)->resolve($request),
            'meta' => ['total' => $rows->count()],
        ]);
    }
}
