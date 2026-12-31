<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Vch\GlnbResource;
use Diepxuan\Catalog\Queries\Gl\Vch\GlnbQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API CHỨNG TỪ NGOẠI BẢNG `GlNb` (NB1) — CRUD (task 561).
 *
 * Web `Gl\Vch\Glnb`; SP `asGLGet/Ins/Upd/DelNB`. Khoá: `stt_rec`.
 *
 * Endpoint:
 * - GET    /api/v1/gl/vch/glnb
 * - POST   /api/v1/gl/vch/glnb
 * - GET    /api/v1/gl/vch/glnb/{stt_rec}
 * - PUT    /api/v1/gl/vch/glnb/{stt_rec}
 * - DELETE /api/v1/gl/vch/glnb/{stt_rec}
 */
class GlnbController
{
    public function index(Request $request, GlnbQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'stt_rec' => ['nullable', 'string', 'max:30'],
            'search'  => ['nullable', 'string', 'max:30'],
            'ma_cty'  => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated['stt_rec'] ?? $validated['search'] ?? null, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => GlnbResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $sttRec, Request $request, GlnbQuery $query): JsonResponse|GlnbResource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->findBySttRec($sttRec, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy chứng từ NB '{$sttRec}'."], 404);
        }

        return new GlnbResource($row);
    }

    public function store(Request $request, GlnbQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $query->insert($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã tạo chứng từ NB '{$data['so_ct']}'."], 201);
    }

    public function update(Request $request, string $sttRec, GlnbQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);
        $data['stt_rec'] = $sttRec;

        try {
            $query->save($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã cập nhật chứng từ NB '{$sttRec}'."]);
    }

    public function destroy(string $sttRec, Request $request, GlnbQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($sttRec, \is_string($maCty) ? $maCty : null);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá chứng từ NB '{$sttRec}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'so_ct'     => ['required', 'string', 'max:20'],
            'ngay_ct'   => ['required', 'date'],
            'tk'        => ['required', 'string', 'max:20'],
            'ma_ct'     => ['nullable', 'string', 'max:5'],
            'stt_rec'   => ['nullable', 'string', 'max:30'],
            'ma_nt'     => ['nullable', 'string', 'max:10'],
            'ty_gia'    => ['nullable', 'numeric'],
            'dien_giai' => ['nullable', 'string', 'max:255'],
            'ps_co'     => ['nullable', 'numeric'],
            'ps_co_nt'  => ['nullable', 'numeric'],
            'ps_no'     => ['nullable', 'numeric'],
            'ps_no_nt'  => ['nullable', 'numeric'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
        ]);
    }
}
