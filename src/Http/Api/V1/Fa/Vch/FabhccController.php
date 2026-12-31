<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Vch\FabhccResource;
use Diepxuan\Catalog\Queries\Fa\Vch\FabhccQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API BÁO HỎNG CCDC `FaBhcc` — CRUD đối xứng web `Fa\Vch\Fabhcc` (task 568).
 *
 * Endpoint:
 * - GET    /api/v1/fa/vch/fabhcc
 * - POST   /api/v1/fa/vch/fabhcc
 * - GET    /api/v1/fa/vch/fabhcc/{id}
 * - PUT    /api/v1/fa/vch/fabhcc/{id}
 * - DELETE /api/v1/fa/vch/fabhcc/{id}
 */
class FabhccController
{
    public function index(Request $request, FabhccQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:30'],
            'ma_cc'  => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated['ma_cc'] ?? $validated['search'] ?? null, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => FabhccResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $id, Request $request, FabhccQuery $query): JsonResponse|FabhccResource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->find($id, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy báo hỏng id '{$id}'."], 404);
        }

        return new FabhccResource($row);
    }

    public function store(Request $request, FabhccQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ma_cc'     => ['required', 'string', 'max:20'],
            'ten_cc'    => ['required', 'string', 'max:255'],
            'so_ct'     => ['required', 'string', 'max:20'],
            'stt_rec'   => ['nullable', 'string', 'max:30'],
            'stt_rec0'  => ['nullable', 'string', 'max:10'],
            'ngay_ct'   => ['nullable', 'date'],
            'dvt'       => ['nullable', 'string', 'max:20'],
            'so_luong'  => ['nullable', 'numeric'],
            'don_gia'   => ['nullable', 'numeric'],
            'ngay_giam' => ['nullable', 'date'],
            'tk_cp'     => ['nullable', 'string', 'max:20'],
            'tk_cc'     => ['nullable', 'string', 'max:20'],
            'ma_bpsd'   => ['nullable', 'string', 'max:20'],
            'gt_da_kh'  => ['nullable', 'numeric'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);

        try {
            $query->insert($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã tạo báo hỏng CCDC '{$data['ma_cc']}'."], 201);
    }

    public function update(Request $request, string $id, FabhccQuery $query): JsonResponse
    {
        $data = $request->validate([
            'ma_cc'     => ['required', 'string', 'max:20'],
            'so_luong'  => ['nullable', 'numeric'],
            'ngay_giam' => ['nullable', 'date'],
            'tk_cp'     => ['nullable', 'string', 'max:20'],
            'ma_bpsd'   => ['nullable', 'string', 'max:20'],
            'gt_da_kh'  => ['nullable', 'numeric'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);
        $data['id'] = $id;

        try {
            $query->save($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã cập nhật báo hỏng id '{$id}'."]);
    }

    public function destroy(string $id, Request $request, FabhccQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($id, \is_string($maCty) ? $maCty : null);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá báo hỏng id '{$id}'."]);
    }
}
