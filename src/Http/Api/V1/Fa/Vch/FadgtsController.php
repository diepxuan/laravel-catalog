<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Vch\FadgtsResource;
use Diepxuan\Catalog\Queries\Fa\Vch\FadgtsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * API THAY ĐỔI NGUYÊN GIÁ TSCĐ `FaDgts` — CRUD (task 563).
 *
 * Web `Fa\Vch\Fadgts`; SP `asFaGet/Ins/Upd/DelDMTS1`.
 * Khoá composite `ma_ts::ma_ts_tgng` → URL `{key}`.
 *
 * Endpoint:
 * - GET    /api/v1/fa/vch/fadgts
 * - POST   /api/v1/fa/vch/fadgts
 * - GET    /api/v1/fa/vch/fadgts/{key}
 * - PUT    /api/v1/fa/vch/fadgts/{key}
 * - DELETE /api/v1/fa/vch/fadgts/{key}
 */
class FadgtsController
{
    public function index(Request $request, FadgtsQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'ma_ts'  => ['nullable', 'string', 'max:20'],
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated['ma_ts'] ?? $validated['search'] ?? null, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => FadgtsResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $key, Request $request, FadgtsQuery $query): JsonResponse|FadgtsResource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->find($key, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy thay đổi nguyên giá '{$key}'."], 404);
        }

        return new FadgtsResource($row);
    }

    public function store(Request $request, FadgtsQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->insert($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã tạo thay đổi nguyên giá '{$result['key']}'.", 'key' => $result['key']], 201);
    }

    public function update(Request $request, string $key, FadgtsQuery $query): JsonResponse
    {
        [$maTs, $tgng] = $this->parseKey($key);
        $data = $this->validatePayload($request);
        $data['ma_ts'] = $maTs;
        $data['ma_ts_tgng'] = $tgng;

        try {
            $query->save($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã cập nhật thay đổi nguyên giá '{$key}'."]);
    }

    public function destroy(string $key, Request $request, FadgtsQuery $query): JsonResponse
    {
        [$maTs, $tgng] = $this->parseKey($key);
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maTs, $tgng, \is_string($maCty) ? $maCty : null);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá thay đổi nguyên giá '{$key}'."]);
    }

    /**
     * @return array{0:string,1:string}
     */
    private function parseKey(string $key): array
    {
        $parts = explode('::', rawurldecode($key));
        if (2 !== \count($parts)) {
            throw new NotFoundHttpException("Khoá thay đổi nguyên giá không hợp lệ: {$key}");
        }

        return [$parts[0], $parts[1]];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_ts'      => ['required', 'string', 'max:20'],
            'ma_ts_tgng' => ['required', 'string', 'max:20'],
            'so_ct'      => ['required', 'string', 'max:12'],
            'ma_ldtg'    => ['required', 'string', 'max:20'],
            'dien_giai'  => ['nullable', 'string', 'max:255'],
            'tang_giam'  => ['nullable', 'boolean'],
            'ngay_ct'    => ['nullable', 'date'],
            'ngay_tg'    => ['nullable', 'date'],
            'ngay_gt_cl' => ['nullable', 'date'],
            'ngay_bdkh'  => ['nullable', 'date'],
            'ngay_tkh'   => ['nullable', 'date'],
            'ngay_giam'  => ['nullable', 'date'],
            'tinh_kh'    => ['nullable', 'boolean'],
            'sua_kh'     => ['nullable', 'boolean'],
            'is_giam'    => ['nullable', 'boolean'],
            'is_tkh'     => ['nullable', 'boolean'],
            'ksd'        => ['nullable', 'boolean'],
            'st_kh'      => ['nullable', 'numeric'],
            'tl_kh'      => ['nullable', 'numeric'],
            'so_luong'   => ['nullable', 'numeric'],
            'ng_gia_n1'  => ['nullable', 'numeric'],
            'ng_gia_n2'  => ['nullable', 'numeric'],
            'ng_gia_n3'  => ['nullable', 'numeric'],
            'ng_gia_n4'  => ['nullable', 'numeric'],
            't_ng_gia'   => ['nullable', 'numeric'],
            'gt_kh_n1'   => ['nullable', 'numeric'],
            'gt_kh_n2'   => ['nullable', 'numeric'],
            'gt_kh_n3'   => ['nullable', 'numeric'],
            'gt_kh_n4'   => ['nullable', 'numeric'],
            't_gt_kh'    => ['nullable', 'numeric'],
            'gt_cl_n1'   => ['nullable', 'numeric'],
            'gt_cl_n2'   => ['nullable', 'numeric'],
            'gt_cl_n3'   => ['nullable', 'numeric'],
            'gt_cl_n4'   => ['nullable', 'numeric'],
            't_gt_cl'    => ['nullable', 'numeric'],
            'kh_th_n1'   => ['nullable', 'numeric'],
            'kh_th_n2'   => ['nullable', 'numeric'],
            'kh_th_n3'   => ['nullable', 'numeric'],
            'kh_th_n4'   => ['nullable', 'numeric'],
            't_kh_th'    => ['nullable', 'numeric'],
            'ma_cty'     => ['nullable', 'string', 'max:3'],
        ]);
    }
}
