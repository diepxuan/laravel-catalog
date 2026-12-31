<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Vch\GlbudgetResource;
use Diepxuan\Catalog\Queries\Gl\Vch\GlbudgetQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API KẾ HOẠCH NGÂN SÁCH `GlBudget` (12 tháng) — CRUD (task 558).
 *
 * Web `Gl\Vch\Glbudget`; SP `asGLGet/Ins/Upd/DelBudget`. Khoá: `stt_rec`.
 *
 * Endpoint:
 * - GET    /api/v1/gl/vch/glbudget?nam=&tk=
 * - POST   /api/v1/gl/vch/glbudget
 * - GET    /api/v1/gl/vch/glbudget/{stt_rec}
 * - PUT    /api/v1/gl/vch/glbudget/{stt_rec}
 * - DELETE /api/v1/gl/vch/glbudget/{stt_rec}
 */
class GlbudgetController
{
    public function index(Request $request, GlbudgetQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'nam'    => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'tk'     => ['nullable', 'string', 'max:20'],
            'ma_tk'  => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => GlbudgetResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $sttRec, Request $request, GlbudgetQuery $query): JsonResponse|GlbudgetResource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->findBySttRec($sttRec, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy ngân sách '{$sttRec}'."], 404);
        }

        return new GlbudgetResource($row);
    }

    public function store(Request $request, GlbudgetQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->insert($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã tạo ngân sách năm {$data['nam']}.", 'stt_rec' => $result['stt_rec']], 201);
    }

    public function update(Request $request, string $sttRec, GlbudgetQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);
        $data['stt_rec'] = $sttRec;

        try {
            $query->save($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã cập nhật ngân sách '{$sttRec}'."]);
    }

    public function destroy(string $sttRec, Request $request, GlbudgetQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($sttRec, \is_string($maCty) ? $maCty : null);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá ngân sách '{$sttRec}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        $rules = [
            'nam'        => ['required', 'integer', 'min:1990', 'max:2100'],
            'tk'         => ['required', 'string', 'max:20'],
            'stt_rec'    => ['nullable', 'string', 'max:30'],
            'tk_du'      => ['nullable', 'string', 'max:20'],
            'ttps_no_co' => ['nullable', 'string', 'max:20'],
            'ma_bp'      => ['nullable', 'string', 'max:20'],
            'ma_phi'     => ['nullable', 'string', 'max:20'],
            'ma_spct'    => ['nullable', 'string', 'max:20'],
            'ma_cty'     => ['nullable', 'string', 'max:3'],
        ];
        for ($i = 1; $i <= 12; ++$i) {
            $rules['t'.$i] = ['nullable', 'numeric'];
        }

        return $request->validate($rules);
    }
}
