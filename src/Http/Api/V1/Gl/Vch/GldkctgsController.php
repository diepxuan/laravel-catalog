<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Vch;

use Diepxuan\Catalog\Queries\Gl\Vch\GldkctgsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API ĐĂNG KÝ CHỨNG TỪ GHI SỔ `GLDKCTGS` — task 255.
 * GET = danh mục CTGS (asGLGetDMCTGS); POST = đăng ký (asGLDKCTGS).
 */
class GldkctgsController
{
    public function index(Request $request, GldkctgsQuery $query): JsonResponse
    {
        $request->validate(['ma_cty' => ['nullable', 'string', 'max:3']]);
        $rows = $query->list($request->query('ma_cty'));

        $data = $rows->map(static fn ($r) => [
            'ma_ct' => $r->ma_ct ?? '',
            'tk' => $r->tk ?? '',
            'ten_ctgs' => $r->ten_ctgs ?? '',
            'so_hieu' => $r->so_hieu ?? '',
            'ngay' => $r->ngay ?? '',
        ])->values();

        return response()->json(['data' => $data, 'meta' => ['total' => $data->count()]]);
    }

    public function store(Request $request, GldkctgsQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'ma_cts' => ['required', 'array', 'min:1'],
            'ma_cts.*' => ['string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $result = $query->register($validated['ma_cts'], $validated['ma_cty'] ?? null);

        if (!empty($result['errors'])) {
            return response()->json(['message' => implode(' ', $result['errors']), 'registered' => $result['registered']], 422);
        }

        return response()->json(['message' => "Đã đăng ký {$result['registered']} chứng từ ghi sổ.", 'registered' => $result['registered']]);
    }
}
