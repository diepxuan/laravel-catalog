<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Vch\FaadjustkhtsResource;
use Diepxuan\Catalog\Queries\Fa\Vch\FaadjustkhtsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API ĐIỀU CHỈNH KHẤU HAO TSCĐ `FaAdjustKhTs` — màn hình CHỈ Sửa (task 566).
 *
 * Web `Fa\Vch\Faadjustkhts` không có Mới/Xoá → API chỉ index/show/update.
 *
 * Endpoint:
 * - GET /api/v1/fa/vch/faadjustkhts?nam=&thang=&ma_ts=
 * - GET /api/v1/fa/vch/faadjustkhts/{ma_ts}
 * - PUT /api/v1/fa/vch/faadjustkhts/{ma_ts}
 */
class FaadjustkhtsController
{
    public function index(Request $request, FaadjustkhtsQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'nam'    => ['nullable', 'integer', 'min:1900', 'max:2999'],
            'thang'  => ['nullable', 'integer', 'min:1', 'max:12'],
            'ma_ts'  => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => FaadjustkhtsResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $maTs, Request $request, FaadjustkhtsQuery $query): JsonResponse|FaadjustkhtsResource
    {
        $maCty = $request->query('ma_cty');
        $nam = $request->query('nam');
        $thang = $request->query('thang');

        $row = $query->find(
            $maTs,
            is_numeric($nam) ? (int) $nam : null,
            is_numeric($thang) ? (int) $thang : null,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy tài sản '{$maTs}'."], 404);
        }

        return new FaadjustkhtsResource($row);
    }

    public function update(Request $request, string $maTs, FaadjustkhtsQuery $query): JsonResponse
    {
        $data = $request->validate([
            'nam'        => ['required', 'integer', 'min:1900', 'max:2999'],
            'thang'      => ['required', 'integer', 'min:1', 'max:12'],
            'ma_ts_tgng' => ['nullable', 'string', 'max:20'],
            'kh_n1'      => ['nullable', 'numeric'],
            'kh_n2'      => ['nullable', 'numeric'],
            'kh_n3'      => ['nullable', 'numeric'],
            'kh_n4'      => ['nullable', 'numeric'],
            'ma_spct'    => ['nullable', 'string', 'max:20'],
            'ma_phi'     => ['nullable', 'string', 'max:20'],
            'ma_bpsd'    => ['nullable', 'string', 'max:20'],
            'tk_kh'      => ['nullable', 'string', 'max:20'],
            'tk_cp'      => ['nullable', 'string', 'max:20'],
            'sua_kh'     => ['nullable', 'boolean'],
            'ma_cty'     => ['nullable', 'string', 'max:3'],
        ]);
        $data['ma_ts'] = $maTs;

        try {
            $result = $query->save($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã điều chỉnh khấu hao '{$result['ma_ts']}'."]);
    }
}
