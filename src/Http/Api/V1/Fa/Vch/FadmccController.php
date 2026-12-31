<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Vch\FadmccResource;
use Diepxuan\Catalog\Queries\Fa\Vch\FadmccQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API SỔ CÔNG CỤ DỤNG CỤ `FaDmcc` — CRUD đối xứng web `Fa\Vch\Fadmcc` (task 567).
 *
 * Khoá nghiệp vụ `ma_cc` + `stt_rec`; SP `asFaGet/Ins/Upd/DelDMCC`.
 *
 * Endpoint:
 * - GET    /api/v1/fa/vch/fadmcc
 * - POST   /api/v1/fa/vch/fadmcc
 * - GET    /api/v1/fa/vch/fadmcc/{stt_rec}
 * - PUT    /api/v1/fa/vch/fadmcc/{stt_rec}
 * - DELETE /api/v1/fa/vch/fadmcc/{stt_rec}
 */
class FadmccController
{
    public function index(Request $request, FadmccQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'ma_cc'  => ['nullable', 'string', 'max:20'],
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated['ma_cc'] ?? $validated['search'] ?? null, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => FadmccResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $sttRec, Request $request, FadmccQuery $query): JsonResponse|FadmccResource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->findBySttRec($sttRec, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy sổ CCDC '{$sttRec}'."], 404);
        }

        return new FadmccResource($row);
    }

    public function store(Request $request, FadmccQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, true);

        try {
            $query->insert($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã tạo sổ CCDC '{$data['ma_cc']}'."], 201);
    }

    public function update(Request $request, string $sttRec, FadmccQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, false);
        $data['stt_rec'] = $sttRec;

        try {
            $query->save($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã cập nhật sổ CCDC '{$sttRec}'."]);
    }

    public function destroy(string $sttRec, Request $request, FadmccQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($sttRec, \is_string($maCty) ? $maCty : null);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá sổ CCDC '{$sttRec}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'ma_cc'       => ['required', 'string', 'max:20'],
            'so_ct'       => ['required', 'string', 'max:20'],
            'ngay_ct'     => ['required', 'date'],
            'ten_cc'      => ['required', 'string', 'max:255'],
            'stt_rec'     => ['nullable', 'string', 'max:30'],
            'dvt'         => ['nullable', 'string', 'max:20'],
            'so_luong'    => ['nullable', 'numeric'],
            'don_gia'     => ['nullable', 'numeric'],
            'ng_gia'      => ['nullable', 'numeric'],
            'gt_da_kh'    => ['nullable', 'numeric'],
            'gt_cl'       => ['nullable', 'numeric'],
            'ky_pb'       => ['nullable', 'numeric'],
            'so_ky'       => ['nullable', 'numeric'],
            'kh_ky'       => ['nullable', 'numeric'],
            'ngay_bdkh'   => ['nullable', 'date'],
            'ngay_gt_cl'  => ['nullable', 'date'],
            'tk_cc'       => ['nullable', 'string', 'max:20'],
            'tk_cp'       => ['nullable', 'string', 'max:20'],
            'ma_bpsd'     => ['nullable', 'string', 'max:20'],
            'ma_spct'     => ['nullable', 'string', 'max:20'],
            'ma_phi'      => ['nullable', 'string', 'max:20'],
            'tinh_kh'     => ['nullable', 'boolean'],
            'sua_kh'      => ['nullable', 'boolean'],
            'ma_cty'      => ['nullable', 'string', 'max:3'],
        ];

        return $request->validate($rules);
    }
}
