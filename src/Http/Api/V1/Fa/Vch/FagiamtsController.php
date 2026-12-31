<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Vch\FagiamtsResource;
use Diepxuan\Catalog\Queries\Fa\Vch\FagiamtsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API GIẢM TSCĐ `FaGiamTs` — CRUD đối xứng web `Fa\Vch\Fagiamts` (task 562).
 *
 * DLL không có Ins: cả Mới lẫn Sửa đều gọi `asFAUpdGiamTS`; xoá `asFADelGiamTS`.
 *
 * Endpoint:
 * - GET    /api/v1/fa/vch/fagiamts
 * - POST   /api/v1/fa/vch/fagiamts
 * - GET    /api/v1/fa/vch/fagiamts/{ma_ts}
 * - PUT    /api/v1/fa/vch/fagiamts/{ma_ts}
 * - DELETE /api/v1/fa/vch/fagiamts/{ma_ts}
 */
class FagiamtsController
{
    public function index(Request $request, FagiamtsQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'ma_ts'  => ['nullable', 'string', 'max:20'],
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated['ma_ts'] ?? $validated['search'] ?? null, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => FagiamtsResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $maTs, Request $request, FagiamtsQuery $query): JsonResponse|FagiamtsResource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->find($maTs, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy giảm TS '{$maTs}'."], 404);
        }

        return new FagiamtsResource($row);
    }

    public function store(Request $request, FagiamtsQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->save($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã tạo giảm TS '{$result['ma_ts']}'."], 201);
    }

    public function update(Request $request, string $maTs, FagiamtsQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);
        $data['ma_ts'] = $maTs;

        try {
            $query->save($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã cập nhật giảm TS '{$maTs}'."]);
    }

    public function destroy(string $maTs, Request $request, FagiamtsQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maTs, \is_string($maCty) ? $maCty : null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá giảm TS '{$maTs}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_ts'        => ['required', 'string', 'max:20'],
            'ma_giam_ts'   => ['required', 'string', 'max:20'],
            'ngay_giam'    => ['required', 'date'],
            'so_ct_giam'   => ['required', 'string', 'max:12'],
            'ngay_ct_giam' => ['required', 'date'],
            'so_luong'     => ['nullable', 'numeric'],
            'ma_cty'       => ['nullable', 'string', 'max:3'],
        ]);
    }
}
