<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Vch;

use Diepxuan\Catalog\Http\Resources\V1\So\Vch\SotaoutEditResource;
use Diepxuan\Catalog\Http\Resources\V1\So\Vch\SotaoutResource;
use Diepxuan\Catalog\Queries\So\Vch\SotaoutQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **HOÁ ĐƠN ĐẦU RA** `SOTaOut` — đối xứng 1-1 với web `So\Vch\Sotaout`
 * (menu `06.10.03`) + `So\Vch\SotaoutEdit` (Task 588: Mới + Xoá).
 *
 * ⚠️ **KHÔNG có `asUpdTAOUT`** trong DB → API chỉ có **Mới + Xoá** (không
 * `update()`), đối xứng màn hình web.
 *
 * | Web                  | API                                   |
 * |----------------------|---------------------------------------|
 * | `So\Vch\Sotaout`     | `Api\V1\So\Vch\SotaoutController`      |
 * | route `so.vch.sotaout` | route `api.v1.so.vch.sotaout`        |
 * | Cùng gọi `Queries\So\Vch\SotaoutQuery`                                |
 *
 * ## ⚠️ BẮT BUỘC PHÂN TRANG — SP trả **84.932 dòng**
 *
 * `asGetTAOUT` (pMa_cty, pStt_rec='', pStt_rec0='', pStruct='0') →
 * **84.932 dòng** (cty 001). Web lọc client + cắt **500 dòng** đầu. API phân
 * trang `?page=&per_page=` (mặc định 50, tối đa 200).
 *
 * ## Bộ lọc (giống web)
 *
 * `search` (so_ct / ma_kh / ten_kh), `ma_cty`.
 *
 * Endpoint:
 * - GET    /api/v1/so/vch/sotaout           danh sách (phân trang)
 * - GET    /api/v1/so/vch/sotaout/{stt_rec} chi tiết (form edit)
 * - POST   /api/v1/so/vch/sotaout           thêm mới (asInsTAOUT — 37 param)
 * - DELETE /api/v1/so/vch/sotaout/{stt_rec} xoá (asDelTAOUT theo stt_rec)
 */
class SotaoutController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/so/vch/sotaout
     */
    public function index(Request $request, SotaoutQuery $query): JsonResponse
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
            'data'    => SotaoutResource::collection($paged)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    /**
     * GET /api/v1/so/vch/sotaout/{stt_rec}
     */
    public function show(string $sttRec, Request $request, SotaoutQuery $query): JsonResponse|SotaoutEditResource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->find($sttRec, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy hoá đơn đầu ra '{$sttRec}'.",
            ], 404);
        }

        return new SotaoutEditResource($row);
    }

    /**
     * POST /api/v1/so/vch/sotaout
     *
     * Đối xứng web `SotaoutEdit::submit()` — gọi `asInsTAOUT` (37 param).
     * `pStt_rec` để `''` → SP tự sinh.
     *
     * ⚠️ GHI DỮ LIỆU THẬT (`TaOut`). Chỉ dùng cho test/demo; không tự gọi trên
     * production khi chưa được duyệt.
     */
    public function store(Request $request, SotaoutQuery $query): JsonResponse
    {
        $data = $request->validate([
            'stt_rec'     => ['nullable', 'string', 'max:20'],
            'stt_rec0'    => ['nullable', 'string', 'max:3'],
            'ma_ct'       => ['nullable', 'string', 'max:3'],
            'ngay_ct'     => ['required', 'date'],
            'thang'       => ['nullable', 'integer', 'min:1', 'max:12'],
            'nam'         => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'ngay_lct'    => ['nullable', 'date'],
            'so_ct'       => ['nullable', 'string', 'max:12'],
            'so_seri'     => ['nullable', 'string', 'max:12'],
            'so_seri_mhd' => ['nullable', 'string', 'max:11'],
            'ma_kh'       => ['required', 'string', 'max:20'],
            'ten_kh'      => ['nullable', 'string', 'max:100'],
            'dia_chi'     => ['nullable', 'string', 'max:255'],
            'ma_so_thue'  => ['nullable', 'string', 'max:20'],
            'ma_vt'       => ['nullable', 'string', 'max:20'],
            'ten_vt'      => ['nullable', 'string', 'max:100'],
            'so_luong'    => ['nullable', 'numeric'],
            'gia'         => ['nullable', 'numeric'],
            'gia_nt'      => ['nullable', 'numeric'],
            'ma_nt'       => ['nullable', 'string', 'max:3'],
            'ty_gia'      => ['nullable', 'numeric'],
            't_tien'      => ['nullable', 'numeric'],
            't_tien_nt'   => ['nullable', 'numeric'],
            'ma_thue'     => ['nullable', 'string', 'max:20'],
            'thue_suat'   => ['nullable', 'numeric'],
            't_thue'      => ['nullable', 'numeric'],
            't_thue_nt'   => ['nullable', 'numeric'],
            'tk_thue'     => ['nullable', 'string', 'max:20'],
            'tk_du'       => ['nullable', 'string', 'max:20'],
            'ma_spct'     => ['nullable', 'string', 'max:20'],
            'ma_lo'       => ['nullable', 'string', 'max:20'],
            'ma_bp'       => ['nullable', 'string', 'max:20'],
            'ma_hd'       => ['nullable', 'string', 'max:20'],
            'ghi_chu'     => ['nullable', 'string', 'max:255'],
            'ma_cty'      => ['nullable', 'string', 'max:3'],
        ]);

        $user = (string) ($request->user()?->name ?? 'SYSTEM');

        try {
            $result = $query->insert($data, $data['ma_cty'] ?? null, $user);
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => 'Không thể thêm hoá đơn đầu ra.',
                'ret'     => $result['ret'],
            ], 422);
        }

        return response()->json([
            'message' => 'Đã thêm hoá đơn GTGT đầu ra.',
            'stt_rec' => $result['stt_rec'],
        ], 201);
    }

    /**
     * DELETE /api/v1/so/vch/sotaout/{stt_rec}
     *
     * Đối xứng web `SotaoutEdit::deleteRecord()` — `asDelTAOUT` theo `stt_rec`.
     *
     * ⚠️ XOÁ DỮ LIỆU THẬT (`TaOut`).
     */
    public function destroy(string $sttRec, Request $request, SotaoutQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $result = $query->delete($sttRec, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể xoá hoá đơn đầu ra '{$sttRec}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        return response()->json(['message' => "Đã xoá hoá đơn đầu ra '{$sttRec}'."]);
    }
}
