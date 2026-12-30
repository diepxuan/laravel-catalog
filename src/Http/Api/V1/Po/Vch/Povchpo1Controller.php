<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\Povchpo1DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\Povchpo1Resource;
use Diepxuan\Catalog\Queries\Po\Vch\Povchpo1Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API **ĐƠN ĐẶT HÀNG MUA** `POVchPO1` — **READ-ONLY**, đối xứng 1-1 với web
 * `Po\Vch\Povchpo1` (menu `10.10.05`).
 *
 * | Web                    | API                                  |
 * |------------------------|--------------------------------------|
 * | `Po\Vch\Povchpo1`      | `Api\V1\Po\Vch\Povchpo1Controller`    |
 * | route `po.vch.povchpo1` | route `api.v1.po.vch.povchpo1`       |
 * | Cùng gọi `Queries\Po\Vch\Povchpo1Query`                               |
 *
 * ## ⚠️ SP `asPOGetPH1` NÉM LỖI — đọc bảng `POPH1`/`POCT1` trực tiếp
 *
 * SP báo `The active result for the query contains no fields` (cùng bug task
 * 127) → web đọc trực tiếp bảng `POPH1` (1 dòng) + `POCT1` (2 dòng chi tiết).
 *
 * ## Tìm kiếm nâng cao (Task 593)
 *
 * 13 tiêu chí: `ngay_ct1/2`, `so_ct1/2`, `so_tien1/2`, `ma_kh`, `nguoi_gd`,
 * `dien_giai`, `ma_kho`, `ma_vt`, `ma_hd`, `ma_bp`, `ma_phi`, `ma_spct`, `so_pdn`.
 * 7 tiêu chí chi tiết lọc qua `whereExists` trên `POCT1` (giống web).
 *
 * ## Master-detail — 3 endpoint
 *
 * | Method | Endpoint | Nội dung |
 * |---|---|---|
 * | GET | `/api/v1/po/vch/povchpo1` | danh sách header (1 dòng) |
 * | GET | `/api/v1/po/vch/povchpo1/{stt_rec}` | header chi tiết |
 * | GET | `/api/v1/po/vch/povchpo1/{stt_rec}/details` | dòng chi tiết (2 dòng) |
 */
class Povchpo1Controller
{
    /** Sub-resource: sinh route `GET .../{id}/details` tự động. */
    public const SUB_RESOURCES = [
        'details' => 'details',
    ];

    /**
     * GET /api/v1/po/vch/povchpo1
     */
    public function index(Request $request, Povchpo1Query $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search'     => ['nullable', 'string', 'max:100'],
            'ma_cty'     => ['nullable', 'string', 'max:3'],
            // Task 593 — 13 tiêu chí tìm kiếm nâng cao (frmPOVchPO1Find).
            'ngay_ct1'   => ['nullable', 'date'],
            'ngay_ct2'   => ['nullable', 'date', 'after_or_equal:ngay_ct1'],
            'so_ct1'     => ['nullable', 'string', 'max:20'],
            'so_ct2'     => ['nullable', 'string', 'max:20'],
            'so_tien1'   => ['nullable', 'numeric'],
            'so_tien2'   => ['nullable', 'numeric'],
            'ma_kh'      => ['nullable', 'string', 'max:20'],
            'nguoi_gd'   => ['nullable', 'string', 'max:50'],
            'dien_giai'  => ['nullable', 'string', 'max:255'],
            'ma_kho'     => ['nullable', 'string', 'max:20'],
            'ma_vt'      => ['nullable', 'string', 'max:20'],
            'ma_hd'      => ['nullable', 'string', 'max:20'],
            'ma_bp'      => ['nullable', 'string', 'max:20'],
            'ma_phi'     => ['nullable', 'string', 'max:20'],
            'ma_spct'    => ['nullable', 'string', 'max:20'],
            'so_pdn'     => ['nullable', 'string', 'max:20'],
        ]);

        return Povchpo1Resource::collection(
            $query->list($validated, $validated['ma_cty'] ?? null)
        );
    }

    /**
     * GET /api/v1/po/vch/povchpo1/{stt_rec}
     */
    public function show(string $sttRec, Request $request, Povchpo1Query $query): JsonResponse|Povchpo1Resource
    {
        $maCty = $request->query('ma_cty');

        $row = $query->findBySttRec(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy đơn đặt hàng mua '{$sttRec}'.",
            ], 404);
        }

        return new Povchpo1Resource($row);
    }

    /**
     * GET /api/v1/po/vch/povchpo1/{stt_rec}/details
     */
    public function details(string $sttRec, Request $request, Povchpo1Query $query): AnonymousResourceCollection
    {
        $maCty = $request->query('ma_cty');

        return Povchpo1DetailResource::collection(
            $query->details(
                $sttRec,
                \is_string($maCty) ? $maCty : null,
            )
        );
    }

    /**
     * POST /api/v1/po/vch/povchpo1 — tạo đơn đặt hàng PO1 (task 583).
     */
    public function store(Request $request, Povchpo1Query $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->saveHeader($data, null, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => "Đã tạo đơn PO1 '{$result['stt_rec']}'.",
            'stt_rec' => $result['stt_rec'],
        ], 201);
    }

    /**
     * PUT /api/v1/po/vch/povchpo1/{stt_rec} — cập nhật PO1 (task 583).
     */
    public function update(Request $request, string $sttRec, Povchpo1Query $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->saveHeader($data, $sttRec, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => "Đã cập nhật PO1 '{$result['stt_rec']}'.",
            'stt_rec' => $result['stt_rec'],
        ]);
    }

    /**
     * DELETE /api/v1/po/vch/povchpo1/{stt_rec} — xoá PO1 (task 583).
     */
    public function destroy(string $sttRec, Request $request, Povchpo1Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($sttRec, \is_string($maCty) ? $maCty : null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá PO1 '{$sttRec}'."]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_kh'       => ['required', 'string', 'max:20'],
            'ngay_ct'     => ['required', 'date'],
            'ngay_lct'    => ['nullable', 'date'],
            'so_ct'       => ['nullable', 'string', 'max:50'],
            'nguoi_gd'    => ['nullable', 'string', 'max:100'],
            'dien_giai'   => ['nullable', 'string', 'max:1000'],
            'ma_tt_po'    => ['nullable', 'string', 'max:20'],
            'ma_nt'       => ['nullable', 'string', 'max:10'],
            'ty_gia'      => ['nullable', 'numeric'],
            't_tien_nt0'  => ['nullable', 'numeric'],
            't_tien0'     => ['nullable', 'numeric'],
            't_thue'      => ['nullable', 'numeric'],
            't_thue_nt'   => ['nullable', 'numeric'],
            't_tt'        => ['nullable', 'numeric'],
            't_tt_nt'     => ['nullable', 'numeric'],
            't_so_luong'  => ['nullable', 'numeric'],
            'trang_thai'  => ['nullable', 'string', 'max:5'],
            'ma_cty'      => ['nullable', 'string', 'max:3'],
            'details'     => ['present', 'array'],
            'details.*.ma_vt'    => ['required_with:details', 'string', 'max:30'],
            'details.*.ten_vt'   => ['nullable', 'string', 'max:255'],
            'details.*.dvt'      => ['nullable', 'string', 'max:20'],
            'details.*.so_luong' => ['nullable', 'numeric'],
            'details.*.gia'      => ['nullable', 'numeric'],
            'details.*.gia_nt0'  => ['nullable', 'numeric'],
            'details.*.ts_gtgt'  => ['nullable', 'numeric'],
            'details.*.ma_kho'   => ['nullable', 'string', 'max:20'],
            'details.*.ma_vitri'  => ['nullable', 'string', 'max:20'],
            'details.*.ma_lo'     => ['nullable', 'string', 'max:30'],
            'details.*.ma_bp'     => ['nullable', 'string', 'max:20'],
            'details.*.ma_phi'    => ['nullable', 'string', 'max:20'],
            'details.*.ma_spct'   => ['nullable', 'string', 'max:30'],
        ]);
    }
}
