<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Co\Proc;

use Diepxuan\Catalog\Http\Resources\V1\Co\Proc\ColkResource;
use Diepxuan\Catalog\Queries\Co\Proc\ColkQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API NHẬP PHÁT SINH LŨY KẾ `COLK` — READ-ONLY (task 532).
 * SP `asGetcolk`; đối xứng web `Co\Proc\Colk`.
 */
class ColkController
{
    public function index(Request $request, ColkQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'nam'     => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'thang'   => ['nullable', 'integer', 'min:1', 'max:12'],
            'ma_spct' => ['nullable', 'string', 'max:30'],
            'tk'      => ['nullable', 'string', 'max:20'],
            'tk_du'   => ['nullable', 'string', 'max:20'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => ColkResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }
}
