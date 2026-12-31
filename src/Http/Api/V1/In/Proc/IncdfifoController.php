<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Proc;

use Diepxuan\Catalog\Http\Resources\V1\In\Proc\IncdfifoResource;
use Diepxuan\Catalog\Queries\In\Proc\IncdfifoQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API NHẬP TỒN KHO ĐẦU KỲ NTXT `INCDFIFO` — READ-ONLY (task 529).
 * SP `asINGetCDFIFO`; đối xứng web `In\Proc\Incdfifo`.
 */
class IncdfifoController
{
    public function index(Request $request, IncdfifoQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'nam'         => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'ma_kho'      => ['nullable', 'string', 'max:20'],
            'ma_vt'       => ['nullable', 'string', 'max:30'],
            'stt_rec_nt'  => ['nullable', 'string', 'max:30'],
            'stt_rec0'    => ['nullable', 'string', 'max:10'],
            'ma_cty'      => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => IncdfifoResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }
}
