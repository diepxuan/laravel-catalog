<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Vch;

use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin2DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin2Resource;
use Diepxuan\Catalog\Queries\In\Vch\Invchin2Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API PHIẾU XUẤT KHO `INVchIN2` — READ-ONLY (task 226).
 * SP `asINFilt2` + `asINGetCT2`; đối xứng web `In\Vch\Invchin2`.
 */
class Invchin2Controller
{
    public const SUB_RESOURCES = ['details' => 'details'];

    public function index(Request $request, Invchin2Query $query): JsonResponse
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'ma_kh'  => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($request->only(['search', 'ma_kh']), $request->query('ma_cty'));

        return response()->json([
            'data'    => Invchin2Resource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $sttRec, Request $request, Invchin2Query $query): JsonResponse|Invchin2Resource
    {
        $header = $query->findBySttRec($sttRec, $request->query('ma_cty'));
        if (null === $header) {
            return response()->json(['message' => "Không tìm thấy phiếu xuất kho '{$sttRec}'."], 404);
        }

        return new Invchin2Resource($header);
    }

    public function details(string $sttRec, Request $request, Invchin2Query $query): JsonResponse
    {
        $rows = $query->details($sttRec, $request->query('ma_cty'));

        return response()->json([
            'data' => Invchin2DetailResource::collection($rows)->resolve($request),
            'meta' => ['total' => $rows->count()],
        ]);
    }
}
