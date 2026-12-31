<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Ca\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Ca\Vch\Cavchca3DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Ca\Vch\Cavchca3Resource;
use Diepxuan\Catalog\Queries\Ca\Vch\Cavchca3Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **BÁO CÓ** `CAVchCA3` — READ-ONLY, đối xứng web `Ca\Vch\Cavchca3`
 * (menu `04.10.06`).
 *
 * | Web                    | API                                  |
 * |------------------------|--------------------------------------|
 * | `Ca\Vch\Cavchca3`      | `Api\V1\Ca\Vch\Cavchca3Controller`    |
 * | route `ca.vch.cavchca3` | route `api.v1.ca.vch.cavchca3`       |
 * | Cùng gọi `Queries\Ca\Vch\Cavchca3Query` (asGLRptNKC03 + CaCt1) |
 *
 * Task 611: lưới danh sách bỏ 2 cột sai `tk_no`/`tk_du`; chi tiết phiếu ở
 * `CACT1` (model `CaCt1`) → sub-resource `details`.
 *
 * Endpoint:
 * - GET /api/v1/ca/vch/cavchca3
 * - GET /api/v1/ca/vch/cavchca3/{stt_rec}/details
 */
class Cavchca3Controller
{
    public const SUB_RESOURCES = ['details' => 'details'];

    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, Cavchca3Query $query): JsonResponse
    {
        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;

        $rows = $query->list($filters, $maCty);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Cavchca3Resource::collection($paged)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    public function details(string $sttRec, Request $request, Cavchca3Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');
        $rows = $query->details($sttRec, \is_string($maCty) ? $maCty : null);

        return response()->json([
            'data' => Cavchca3DetailResource::collection($rows)->resolve($request),
            'meta' => ['total' => $rows->count()],
        ]);
    }

    /**
     * GET /api/v1/ca/vch/cavchca3/{stt_rec} — header phiếu (CaPh1).
     */
    public function show(string $sttRec, Request $request, Cavchca3Query $query): JsonResponse|Cavchca3Resource
    {
        $maCty = $request->query('ma_cty');
        $header = $query->findBySttRec($sttRec, \is_string($maCty) ? $maCty : null);

        if (null === $header) {
            return response()->json(['message' => "Không tìm thấy báo có '{$sttRec}'."], 404);
        }

        return new Cavchca3Resource($header);
    }

    /**
     * POST /api/v1/ca/vch/cavchca3 — tạo báo có (task 530).
     */
    public function store(Request $request, Cavchca3Query $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->saveHeader($data, null, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã tạo báo có '{$result['stt_rec']}'.", 'stt_rec' => $result['stt_rec']], 201);
    }

    /**
     * PUT /api/v1/ca/vch/cavchca3/{stt_rec} — cập nhật báo có (task 530).
     */
    public function update(Request $request, string $sttRec, Cavchca3Query $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->saveHeader($data, $sttRec, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã cập nhật báo có '{$result['stt_rec']}'.", 'stt_rec' => $result['stt_rec']]);
    }

    /**
     * DELETE /api/v1/ca/vch/cavchca3/{stt_rec} — xoá báo có (task 530).
     */
    public function destroy(string $sttRec, Request $request, Cavchca3Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($sttRec, \is_string($maCty) ? $maCty : null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá báo có '{$sttRec}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ngay_ct'    => ['required', 'date'],
            'ngay_lct'   => ['nullable', 'date'],
            'so_ct'      => ['nullable', 'string', 'max:50'],
            'ma_kh'      => ['nullable', 'string', 'max:20'],
            'dia_chi'    => ['nullable', 'string', 'max:255'],
            'nguoi_gd'   => ['nullable', 'string', 'max:100'],
            'dien_giai'  => ['nullable', 'string', 'max:500'],
            'tk_no'      => ['nullable', 'string', 'max:20'],
            'ma_nt'      => ['nullable', 'string', 'max:10'],
            'ty_gia'     => ['nullable', 'numeric'],
            't_tien_nt'  => ['nullable', 'numeric'],
            't_tien'     => ['nullable', 'numeric'],
            'ma_cty'     => ['nullable', 'string', 'max:3'],
            'details'    => ['present', 'array'],
            'details.*.ma_tk'    => ['required_with:details', 'string', 'max:20'],
            'details.*.ps_no'    => ['nullable', 'numeric'],
            'details.*.ps_co'    => ['nullable', 'numeric'],
            'details.*.ps_no_nt' => ['nullable', 'numeric'],
            'details.*.ps_co_nt' => ['nullable', 'numeric'],
            'details.*.dien_giai' => ['nullable', 'string', 'max:500'],
            'details.*.ma_kh'    => ['nullable', 'string', 'max:20'],
            'details.*.ma_ku'    => ['nullable', 'string', 'max:20'],
            'details.*.ma_lo'    => ['nullable', 'string', 'max:30'],
            'details.*.ma_bp'    => ['nullable', 'string', 'max:20'],
            'details.*.ma_hd'    => ['nullable', 'string', 'max:30'],
            'details.*.ma_phi'   => ['nullable', 'string', 'max:20'],
            'details.*.ma_spct'  => ['nullable', 'string', 'max:30'],
        ]);
    }
}
