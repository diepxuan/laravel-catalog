<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Dict;

use Diepxuan\Catalog\Http\Resources\V1\So\Dict\SidmhdResource;
use Diepxuan\Catalog\Queries\So\Dict\SidmhdQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API danh mục HỢP ĐỒNG `SiDmHd` — CRUD đối xứng web `So\Dict\Sidmhd` (task 570).
 *
 * Bảng dùng chung 3 phân hệ SO/PO/IN; `Po\Dict\SidmhdController` và
 * `In\Dict\SidmhdController` kế thừa controller này (khác `routeName()`).
 *
 * Endpoint:
 * - GET    /api/v1/so/dict/sidmhd
 * - POST   /api/v1/so/dict/sidmhd
 * - GET    /api/v1/so/dict/sidmhd/{ma_hd}
 * - PUT    /api/v1/so/dict/sidmhd/{ma_hd}
 * - DELETE /api/v1/so/dict/sidmhd/{ma_hd}
 */
class SidmhdController
{
    /**
     * GET /api/v1/so/dict/sidmhd
     */
    public function index(Request $request, SidmhdQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_hd'  => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'  => SidmhdResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'  => ['total' => $rows->count()],
        ]);
    }

    /**
     * GET /api/v1/so/dict/sidmhd/{ma_hd}
     */
    public function show(string $maHd, Request $request, SidmhdQuery $query): JsonResponse|SidmhdResource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->findByCode($maHd, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy hợp đồng '{$maHd}'."], 404);
        }

        return new SidmhdResource($row);
    }

    /**
     * POST /api/v1/so/dict/sidmhd
     */
    public function store(Request $request, SidmhdQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ma_hd'    => ['required', 'string', 'max:20'],
            'so_hd'    => ['required', 'string', 'max:20'],
            'ten_hd'   => ['required', 'string', 'max:255'],
            'ma_nhhd'  => ['nullable', 'string', 'max:20'],
            'loai'     => ['nullable', 'string', 'max:20'],
            'ngay_hd'  => ['nullable', 'date'],
            'ngay_hh'  => ['nullable', 'date'],
            'ma_kh'    => ['nullable', 'string', 'max:20'],
            'noi_dung' => ['nullable', 'string', 'max:500'],
            'ma_nt'    => ['nullable', 'string', 'max:10'],
            'tien'     => ['nullable', 'numeric'],
            'tien_nt'  => ['nullable', 'numeric'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo '{$result['ma_hd']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo '{$result['ma_hd']}'."], 201);
    }

    /**
     * PUT /api/v1/so/dict/sidmhd/{ma_hd}
     */
    public function update(Request $request, string $maHd, SidmhdQuery $query): JsonResponse
    {
        $data = $request->validate([
            'so_hd'    => ['required', 'string', 'max:20'],
            'ten_hd'   => ['required', 'string', 'max:255'],
            'ma_nhhd'  => ['nullable', 'string', 'max:20'],
            'loai'     => ['nullable', 'string', 'max:20'],
            'ngay_hd'  => ['nullable', 'date'],
            'ngay_hh'  => ['nullable', 'date'],
            'ma_kh'    => ['nullable', 'string', 'max:20'],
            'noi_dung' => ['nullable', 'string', 'max:500'],
            'ma_nt'    => ['nullable', 'string', 'max:10'],
            'tien'     => ['nullable', 'numeric'],
            'tien_nt'  => ['nullable', 'numeric'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $result = $query->update($maHd, $data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$result['ma_hd']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật '{$result['ma_hd']}'."]);
    }

    /**
     * DELETE /api/v1/so/dict/sidmhd/{ma_hd}
     */
    public function destroy(string $maHd, Request $request, SidmhdQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maHd, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá '{$maHd}'."]);
    }
}
