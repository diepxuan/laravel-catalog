<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Vch;

use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin1DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin1Resource;
use Diepxuan\Catalog\Queries\In\Vch\Invchin1Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API PHIẾU NHẬP KHO `INVchIN1` — READ-ONLY, đối xứng web `In\Vch\Invchin1` (task 103).
 * SP `asINFilt1` (list) + `asINGetCT1` (chi tiết).
 */
class Invchin1Controller
{
    public const SUB_RESOURCES = ['details' => 'details'];

    public function index(Request $request, Invchin1Query $query): JsonResponse
    {
        $request->validate([
            'search'  => ['nullable', 'string', 'max:100'],
            'ma_kh'   => ['nullable', 'string', 'max:20'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($request->only(['search', 'ma_kh']), $request->query('ma_cty'));

        return response()->json([
            'data'    => Invchin1Resource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $sttRec, Request $request, Invchin1Query $query): JsonResponse|Invchin1Resource
    {
        $header = $query->findBySttRec($sttRec, $request->query('ma_cty'));
        if (null === $header) {
            return response()->json(['message' => "Không tìm thấy phiếu nhập kho '{$sttRec}'."], 404);
        }

        return new Invchin1Resource($header);
    }

    public function details(string $sttRec, Request $request, Invchin1Query $query): JsonResponse
    {
        $rows = $query->details($sttRec, $request->query('ma_cty'));

        return response()->json([
            'data' => Invchin1DetailResource::collection($rows)->resolve($request),
            'meta' => ['total' => $rows->count()],
        ]);
    }
}
