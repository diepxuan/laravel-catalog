<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Co\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Co\Vch\Codmcptt171502Resource;
use Diepxuan\Catalog\Queries\Co\Vch\Codmcptt171502Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API DANH MỤC CHI PHÍ TRẢ TRƯỚC CoDMCPTT — READ-ONLY (task 504).
 * SP `asCoGetDMCPTT` (3 tham số); đối xứng web `Co\Vch\Codmcptt171502`.
 */
class Codmcptt171502Controller
{
    public function index(Request $request, Codmcptt171502Query $query): JsonResponse
    {
        $validated = $request->validate([
            'ma_cptt' => ['nullable', 'string', 'max:30'],
            'thoi_kh' => ['nullable', 'integer'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => Codmcptt171502Resource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }
}
