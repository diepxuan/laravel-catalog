<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\PotainEditResource;
use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\PotainResource;
use Diepxuan\Catalog\Queries\Po\Vch\PotainQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **HOÁ ĐƠN GTGT ĐẦU VÀO** `POTaIn` — đối xứng 1-1 với web `Po\Vch\Potain`
 * (menu `10.10.53`) + `Po\Vch\PotainEdit` (Task 589: Mới + Xem/Xoá).
 *
 * ⚠️ **KHÔNG có SP update** trong DB → API chỉ có **Mới + Xoá** (không `update()`).
 *
 * | Web                  | API                                  |
 * |----------------------|--------------------------------------|
 * | `Po\Vch\Potain`      | `Api\V1\Po\Vch\PotainController`      |
 * | route `po.vch.potain` | route `api.v1.po.vch.potain`         |
 * | Cùng gọi `Queries\Po\Vch\PotainQuery`                                |
 *
 * ## ⚠️ SP `asGetTain` BẮT BUỘC `stt_rec` — đọc bảng `Tain` trực tiếp
 *
 * `asGetTain` lọc theo `stt_rec` → để trống = 0 dòng. Web đọc trực tiếp bảng
 * `Tain` (**79 dòng** cty 001). API làm y hệt.
 *
 * ## Phân trang — web cắt 500 dòng
 *
 * Web `slice(0, 500)` + hiển thị tổng. API phân trang `?page=&per_page=`
 * (mặc định 50, tối đa 200), tổng trong `meta.total`.
 *
 * ## Bộ lọc
 *
 * `search` (so_ct / so_ct0 / ma_kh / ten_kh), `ma_cty`.
 *
 * Endpoint:
 * - GET    /api/v1/po/vch/potain           danh sách (phân trang)
 * - GET    /api/v1/po/vch/potain/{stt_rec} chi tiết (form Xem/Xoá — asGetTain)
 * - POST   /api/v1/po/vch/potain           thêm mới (asInsTaIn — 42 param)
 * - DELETE /api/v1/po/vch/potain/{stt_rec} xoá (asDelTain theo stt_rec)
 */
class PotainController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    /**
     * GET /api/v1/po/vch/potain
     */
    public function index(Request $request, PotainQuery $query): JsonResponse
    {
        $page    = (int) ($request->query('page', 1));
        $perPage = (int) ($request->query('per_page', self::PER_PAGE_DEFAULT));

        $filters = $request->except(['page', 'per_page']);
        $maCty   = isset($filters['ma_cty']) && \is_string($filters['ma_cty']) ? $filters['ma_cty'] : null;

        $rows = $query->list($filters, $maCty);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $pag    = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => PotainResource::collection($pag)->resolve($request),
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
     * GET /api/v1/po/vch/potain/{stt_rec}
     */
    public function show(string $sttRec, Request $request, PotainQuery $query): JsonResponse|PotainEditResource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->find($sttRec, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy hoá đơn đầu vào '{$sttRec}'.",
            ], 404);
        }

        return new PotainEditResource($row);
    }

    /**
     * POST /api/v1/po/vch/potain
     *
     * Đối xứng web `PotainEdit::submit()` — `asInsTaIn` (42 param).
     * `pStt_rec` để `''` → SP tự sinh. ⚠️ GHI DỮ LIỆU THẬT (`Tain`).
     */
    public function store(Request $request, PotainQuery $query): JsonResponse
    {
        $data = $request->validate([
            'stt_rec'      => ['nullable', 'string', 'max:20'],
            'stt_rec0'     => ['nullable', 'string', 'max:3'],
            'ma_ct'        => ['nullable', 'string', 'max:3'],
            'ma_bp'        => ['nullable', 'string', 'max:20'],
            'ngay_ct'      => ['required', 'date'],
            'so_seri_mhd'  => ['nullable', 'string', 'max:20'],
            'ngay_ct0'     => ['nullable', 'date'],
            'so_ct'        => ['nullable', 'string', 'max:20'],
            'so_ct0'       => ['required', 'string', 'max:20'],
            'so_seri0'     => ['nullable', 'string', 'max:20'],
            'mau_bc'       => ['nullable', 'string', 'max:3'],
            'ma_kh'        => ['required', 'string', 'max:20'],
            'ten_kh'       => ['nullable', 'string', 'max:100'],
            'dia_chi'      => ['nullable', 'string', 'max:255'],
            'ma_so_thue'   => ['nullable', 'string', 'max:20'],
            'ma_vt'        => ['nullable', 'string', 'max:20'],
            'ten_vt'       => ['nullable', 'string', 'max:100'],
            'so_luong'     => ['nullable', 'numeric'],
            'gia_nt'       => ['nullable', 'numeric'],
            'tien_hang_nt' => ['nullable', 'numeric'],
            'thue_nk_nt'   => ['nullable', 'numeric'],
            'thue_ttdb_nt' => ['nullable', 'numeric'],
            't_tien_nt'    => ['nullable', 'numeric'],
            'thue_suat'    => ['nullable', 'numeric'],
            't_thue_nt'    => ['nullable', 'numeric'],
            'ma_nt'        => ['nullable', 'string', 'max:3'],
            'ty_gia'       => ['nullable', 'numeric'],
            'gia'          => ['nullable', 'numeric'],
            'tien_hang'    => ['nullable', 'numeric'],
            'thue_nk'      => ['nullable', 'numeric'],
            'thue_ttdb'    => ['nullable', 'numeric'],
            't_tien'       => ['nullable', 'numeric'],
            't_thue'       => ['nullable', 'numeric'],
            'tk_thue_no'   => ['nullable', 'string', 'max:20'],
            'tk_du'        => ['nullable', 'string', 'max:20'],
            'ghi_chu'      => ['nullable', 'string', 'max:255'],
            'ma_spct'      => ['nullable', 'string', 'max:20'],
            'ma_lo'        => ['nullable', 'string', 'max:20'],
            'vat_nk'       => ['nullable', 'string', 'max:3'],
            'stt_rec_pc'   => ['nullable', 'string', 'max:20'],
            'ma_cty'       => ['nullable', 'string', 'max:3'],
        ]);

        $user = (string) ($request->user()?->name ?? 'SYSTEM');

        try {
            $result = $query->insert($data, $data['ma_cty'] ?? null, $user);
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => 'Không thể thêm hoá đơn đầu vào.',
                'ret'     => $result['ret'],
            ], 422);
        }

        return response()->json([
            'message' => 'Đã thêm hoá đơn GTGT đầu vào.',
            'stt_rec' => $result['stt_rec'],
        ], 201);
    }

    /**
     * DELETE /api/v1/po/vch/potain/{stt_rec}
     *
     * Đối xứng web `PotainEdit::deleteRecord()` — `asDelTain`. ⚠️ XOÁ THẬT (`Tain`).
     */
    public function destroy(string $sttRec, Request $request, PotainQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $result = $query->delete($sttRec, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể xoá hoá đơn đầu vào '{$sttRec}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        return response()->json(['message' => "Đã xoá hoá đơn đầu vào '{$sttRec}'."]);
    }
}
