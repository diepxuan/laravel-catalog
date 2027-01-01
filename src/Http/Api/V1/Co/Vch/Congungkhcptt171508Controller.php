<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Co\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Co\Vch\Congungkhcptt171508Resource;
use Diepxuan\Catalog\Queries\Co\Vch\Congungkhcptt171508Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API DANH MỤC CHI PHÍ TRẢ TRƯỚC CoNgungKHCPTT — READ-ONLY (task 505).
 * SP `asCoGetDMCPTT` (3 tham số); đối xứng web `Co\Vch\Congungkhcptt171508`.
 */
class Congungkhcptt171508Controller
{
    public function index(Request $request, Congungkhcptt171508Query $query): JsonResponse
    {
        $validated = $request->validate([
            'ma_cptt' => ['nullable', 'string', 'max:30'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => Congungkhcptt171508Resource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }
}
