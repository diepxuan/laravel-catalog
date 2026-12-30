<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Po\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\Povchpo5DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Po\Vch\Povchpo5Resource;
use Diepxuan\Catalog\Queries\Po\Vch\Povchpo5Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API PHIẾU XUẤT TRẢ LẠI — **READ-ONLY**, đối xứng 1-1 với web `Po\Vch\Povchpo5`.
 *
 * | Web                       | API                                  |
 * |---------------------------|--------------------------------------|
 * | `Po\Vch\Povchpo5`         | `Api\V1\Po\Vch\Povchpo5Controller`   |
 * | route `po.vch.povchpo5`   | route `api.v1.po.vch.povchpo5`       |
 * | uri `/simba/po/vch/povchpo5` | uri `/api/v1/po/vch/povchpo5`     |
 * | Cùng gọi `Queries\Po\Vch\Povchpo5Query`                              |
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web chỉ hiển thị danh sách + chọn một phiếu xem chi tiết, không nút
 * thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## Tìm kiếm nâng cao (Task 595)
 *
 * 15 tiêu chí: `ngay_ct1/2`, `so_ct1/2`, `so_tien1/2`, `ma_kh`, `ma_httt`,
 * `nguoi_gd`, `dien_giai` (header POPH5) + `ma_kho`, `ma_vt`, `tk_vt`, `ma_lo`,
 * `ma_hd`, `ma_bp`, `ma_spct`, `ma_phi` (chi tiết POCT5).
 *
 * ## Master-detail — 3 endpoint
 *
 * | Method | Endpoint | Nội dung |
 * |---|---|---|
 * | GET | `/api/v1/po/vch/povchpo5` | danh sách header (26 dòng) |
 * | GET | `/api/v1/po/vch/povchpo5/{stt_rec}` | header chi tiết |
 * | GET | `/api/v1/po/vch/povchpo5/{stt_rec}/details` | dòng chi tiết (5 dòng) |
 *
 * ## ⚠️ `asPOFilt5` nhận SQL WHERE fragment — KHÔNG truyền thô
 *
 * Query tự dựng WHERE + escape quote giống web. Xem `Povchpo5Query`.
 */
class Povchpo5Controller
{
    /** Sub-resource: sinh route `GET .../{id}/details` tự động. */
    public const SUB_RESOURCES = [
        'details' => 'details',
    ];

    /**
     * GET /api/v1/po/vch/povchpo5
     */
    public function index(Request $request, Povchpo5Query $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search'    => ['nullable', 'string', 'max:100'],
            'ma_kh'     => ['nullable', 'string', 'max:20'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
            // Task 595 — 15 tiêu chí tìm kiếm nâng cao (frmPOVchPO5Find).
            'ngay_ct1'  => ['nullable', 'date'],
            'ngay_ct2'  => ['nullable', 'date', 'after_or_equal:ngay_ct1'],
            'so_ct1'    => ['nullable', 'string', 'max:20'],
            'so_ct2'    => ['nullable', 'string', 'max:20'],
            'so_tien1'  => ['nullable', 'numeric'],
            'so_tien2'  => ['nullable', 'numeric'],
            'ma_httt'   => ['nullable', 'string', 'max:20'],
            'nguoi_gd'  => ['nullable', 'string', 'max:50'],
            'dien_giai' => ['nullable', 'string', 'max:255'],
            'ma_kho'    => ['nullable', 'string', 'max:20'],
            'ma_vt'     => ['nullable', 'string', 'max:20'],
            'tk_vt'     => ['nullable', 'string', 'max:20'],
            'ma_lo'     => ['nullable', 'string', 'max:20'],
            'ma_hd'     => ['nullable', 'string', 'max:20'],
            'ma_bp'     => ['nullable', 'string', 'max:20'],
            'ma_spct'   => ['nullable', 'string', 'max:20'],
            'ma_phi'    => ['nullable', 'string', 'max:20'],
        ]);

        return Povchpo5Resource::collection($query->list($validated));
    }

    /**
     * GET /api/v1/po/vch/povchpo5/{stt_rec}
     */
    public function show(string $sttRec, Request $request, Povchpo5Query $query): JsonResponse|Povchpo5Resource
    {
        $maCty = $request->query('ma_cty');

        $row = $query->findBySttRec(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy phiếu xuất trả lại '{$sttRec}'.",
            ], 404);
        }

        return new Povchpo5Resource($row);
    }

    /**
     * GET /api/v1/po/vch/povchpo5/{stt_rec}/details
     */
    public function details(string $sttRec, Request $request, Povchpo5Query $query): AnonymousResourceCollection
    {
        $maCty = $request->query('ma_cty');

        return Povchpo5DetailResource::collection(
            $query->details(
                $sttRec,
                \is_string($maCty) ? $maCty : null,
            )
        );
    }

    /**
     * POST /api/v1/po/vch/povchpo5 — tạo phiếu PO5 (task 586).
     */
    public function store(Request $request, Povchpo5Query $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->saveHeader($data, null, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => "Đã tạo phiếu PO5 '{$result['stt_rec']}'.",
            'stt_rec' => $result['stt_rec'],
        ], 201);
    }

    /**
     * PUT /api/v1/po/vch/povchpo5/{stt_rec} — cập nhật phiếu PO5 (task 586).
     */
    public function update(Request $request, string $sttRec, Povchpo5Query $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->saveHeader($data, $sttRec, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => "Đã cập nhật phiếu PO5 '{$result['stt_rec']}'.",
            'stt_rec' => $result['stt_rec'],
        ]);
    }

    /**
     * DELETE /api/v1/po/vch/povchpo5/{stt_rec} — xoá phiếu PO5 (task 586).
     */
    public function destroy(string $sttRec, Request $request, Povchpo5Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($sttRec, \is_string($maCty) ? $maCty : null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá phiếu PO5 '{$sttRec}'."]);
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
            'so_seri'     => ['nullable', 'string', 'max:50'],
            'so_seri_mhd' => ['nullable', 'string', 'max:50'],
            'ten_kh_vat'  => ['nullable', 'string', 'max:255'],
            'dia_chi_vat' => ['nullable', 'string', 'max:255'],
            'ma_so_thue'  => ['nullable', 'string', 'max:50'],
            'nguoi_gd'    => ['nullable', 'string', 'max:100'],
            'dien_giai'   => ['nullable', 'string', 'max:1000'],
            'ma_nt'       => ['nullable', 'string', 'max:10'],
            'ty_gia'      => ['nullable', 'numeric'],
            'ma_httt'     => ['nullable', 'string', 'max:20'],
            'tk_pt'       => ['nullable', 'string', 'max:20'],
            'tk_thue'     => ['nullable', 'string', 'max:20'],
            't_tien'      => ['nullable', 'numeric'],
            't_thue'      => ['nullable', 'numeric'],
            't_tt'        => ['nullable', 'numeric'],
            't_so_luong'  => ['nullable', 'numeric'],
            'gia_dd'      => ['nullable', 'numeric'],
            'ma_cty'      => ['nullable', 'string', 'max:3'],
            'details'     => ['present', 'array'],
            'details.*.ma_vt'    => ['required_with:details', 'string', 'max:30'],
            'details.*.ten_vt'   => ['nullable', 'string', 'max:255'],
            'details.*.dvt'      => ['nullable', 'string', 'max:20'],
            'details.*.so_luong' => ['nullable', 'numeric'],
            'details.*.gia'      => ['nullable', 'numeric'],
            'details.*.ts_gtgt'  => ['nullable', 'numeric'],
            'details.*.ma_kho'   => ['nullable', 'string', 'max:20'],
            'details.*.ma_lo'    => ['nullable', 'string', 'max:30'],
            'details.*.ma_bp'    => ['nullable', 'string', 'max:20'],
            'details.*.ma_hd'    => ['nullable', 'string', 'max:30'],
            'details.*.ma_phi'   => ['nullable', 'string', 'max:20'],
            'details.*.ma_spct'  => ['nullable', 'string', 'max:30'],
        ]);
    }
}
