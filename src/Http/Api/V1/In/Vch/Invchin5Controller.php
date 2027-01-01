<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Vch;

use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin5DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin5Resource;
use Diepxuan\Catalog\Queries\In\Vch\Invchin5Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API PHIẾU XUẤT CCDC `INVchIN5` — READ-ONLY (task 228).
 * SP `asINFilt5` + `asINGetCt5`; đối xứng web `In\Vch\Invchin5`.
 */
class Invchin5Controller
{
    public const SUB_RESOURCES = ['details' => 'details'];

    public function index(Request $request, Invchin5Query $query): JsonResponse
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'ma_kh'  => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($request->only(['search', 'ma_kh']), $request->query('ma_cty'));

        return response()->json([
            'data'    => Invchin5Resource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $sttRec, Request $request, Invchin5Query $query): JsonResponse|Invchin5Resource
    {
        $header = $query->findBySttRec($sttRec, $request->query('ma_cty'));
        if (null === $header) {
            return response()->json(['message' => "Không tìm thấy phiếu IN5 '{$sttRec}'."], 404);
        }

        return new Invchin5Resource($header);
    }

    public function details(string $sttRec, Request $request, Invchin5Query $query): JsonResponse
    {
        $rows = $query->details($sttRec, $request->query('ma_cty'));

        return response()->json([
            'data' => Invchin5DetailResource::collection($rows)->resolve($request),
            'meta' => ['total' => $rows->count()],
        ]);
    }
}
