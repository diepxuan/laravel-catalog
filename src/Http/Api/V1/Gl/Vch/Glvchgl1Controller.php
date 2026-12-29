<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Gl\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Gl\Vch\Glvchgl1DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\Gl\Vch\Glvchgl1Resource;
use Diepxuan\Catalog\Queries\Gl\Vch\Glvchgl1Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API PHIẾU KẾ TOÁN — đối xứng 1-1 với web `Gl\Vch\Glvchgl1` (đọc)
 * + `Gl\Vch\Glvchgl1Edit` (Task 592: Mới/Sửa/Xoá).
 *
 * | Web                       | API                                  |
 * |---------------------------|--------------------------------------|
 * | `Gl\Vch\Glvchgl1`         | `Api\V1\Gl\Vch\Glvchgl1Controller`   |
 * | route `gl.vch.glvchgl1`   | route `api.v1.gl.vch.glvchgl1`       |
 * | uri `/simba/gl/vch/glvchgl1` | uri `/api/v1/gl/vch/glvchgl1`     |
 * | Cùng gọi `Queries\Gl\Vch\Glvchgl1Query`                              |
 *
 * ## GHI (Task 592)
 *
 * `POST` tạo phiếu (asGLInsPH1 + asGLInsCt1), `PUT/PATCH` sửa (asGLUpdPH1 +
 * asGLDelCt1 + asGLInsCt1), `DELETE` xoá (asGLDelPh1). ⚠️ GHI DỮ LIỆU THẬT.
 *
 * ## Tìm kiếm nâng cao (Task 597)
 *
 * 11 tiêu chí: header `ngay_ct1/2`, `so_ct1/2`, `so_tien1/2` (GLPH1) +
 * chi tiết `ma_kh`, `tk`, `ma_bp`, `ma_phi`, `ma_hd`, `ma_spct`, `ma_lo`,
 * `dien_giai` (GLCT1). Query dựng `pKeyPh`/`pKeyCt` bằng `escape()`.
 *
 * ## Master-detail — 3 endpoint
 *
 * | Method | Endpoint | Nội dung |
 * |---|---|---|
 * | GET | `/api/v1/gl/vch/glvchgl1` | danh sách header (`?search=`) |
 * | GET | `/api/v1/gl/vch/glvchgl1/{stt_rec}` | header chi tiết |
 * | GET | `/api/v1/gl/vch/glvchgl1/{stt_rec}/details` | các dòng chi tiết |
 *
 * ## ⚠️ `asGLFilt1` nhận SQL WHERE fragment — KHÔNG truyền thô
 *
 * Query tự dựng WHERE từ hằng + `search` đã escape quote (giống web). Xem
 * `Glvchgl1Query` để biết chi tiết an toàn.
 */
class Glvchgl1Controller
{
    /**
     * Sub-resource: sinh route `GET .../{id}/details` tự động.
     *
     * @var array<string, string>
     */
    public const SUB_RESOURCES = [
        'details' => 'details',
    ];

    /**
     * GET /api/v1/gl/vch/glvchgl1
     */
    public function index(Request $request, Glvchgl1Query $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search'    => ['nullable', 'string', 'max:100'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
            // Task 597 — 11 tiêu chí tìm kiếm nâng cao (frmGlVchGL1Find).
            'ngay_ct1'  => ['nullable', 'date'],
            'ngay_ct2'  => ['nullable', 'date', 'after_or_equal:ngay_ct1'],
            'so_ct1'    => ['nullable', 'string', 'max:20'],
            'so_ct2'    => ['nullable', 'string', 'max:20'],
            'so_tien1'  => ['nullable', 'numeric'],
            'so_tien2'  => ['nullable', 'numeric'],
            'ma_kh'     => ['nullable', 'string', 'max:20'],
            'tk'        => ['nullable', 'string', 'max:20'],
            'ma_bp'     => ['nullable', 'string', 'max:20'],
            'ma_phi'    => ['nullable', 'string', 'max:20'],
            'ma_hd'     => ['nullable', 'string', 'max:20'],
            'ma_spct'   => ['nullable', 'string', 'max:20'],
            'ma_lo'     => ['nullable', 'string', 'max:20'],
            'dien_giai' => ['nullable', 'string', 'max:255'],
        ]);

        return Glvchgl1Resource::collection($query->list($validated));
    }

    /**
     * GET /api/v1/gl/vch/glvchgl1/{stt_rec}
     */
    public function show(string $sttRec, Request $request, Glvchgl1Query $query): JsonResponse|Glvchgl1Resource
    {
        $maCty = $request->query('ma_cty');

        $row = $query->findBySttRec(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy phiếu kế toán '{$sttRec}'.",
            ], 404);
        }

        return new Glvchgl1Resource($row);
    }

    /**
     * GET /api/v1/gl/vch/glvchgl1/{stt_rec}/details
     */
    public function details(string $sttRec, Request $request, Glvchgl1Query $query): AnonymousResourceCollection
    {
        $maCty = $request->query('ma_cty');

        return Glvchgl1DetailResource::collection(
            $query->details(
                $sttRec,
                \is_string($maCty) ? $maCty : null,
            )
        );
    }

    /**
     * POST /api/v1/gl/vch/glvchgl1
     *
     * Tạo phiếu kế toán: sinh `stt_rec` → `asGLInsPh1` (22 param) → `asGLInsCt1`
     * cho từng dòng `chi_tiet`. Đối xứng web `Glvchgl1Edit::submit()` (create).
     *
     * ⚠️ GHI DỮ LIỆU THẬT (`GlPh1` + `GlCt1`).
     */
    public function store(Request $request, Glvchgl1Query $query): JsonResponse
    {
        return $this->persist($request, $query, false);
    }

    /**
     * PUT/PATCH /api/v1/gl/vch/glvchgl1/{stt_rec}
     *
     * Sửa phiếu: `asGLUpdPh1` → `asGLDelCt1` → ghi lại `chi_tiet`.
     * Đối xứng web `Glvchgl1Edit::submit()` (edit). ⚠️ GHI DỮ LIỆU THẬT.
     */
    public function update(Request $request, string $sttRec, Glvchgl1Query $query): JsonResponse
    {
        $request->merge(['stt_rec' => $sttRec]);

        return $this->persist($request, $query, true);
    }

    /**
     * DELETE /api/v1/gl/vch/glvchgl1/{stt_rec}
     *
     * Xoá cả phiếu — `asGLDelPh1` (pMa_cty, pStt_rec, pLUser).
     * Đối xứng web `Glvchgl1Edit::deleteVoucher()`. ⚠️ XOÁ THẬT.
     */
    public function destroy(string $sttRec, Request $request, Glvchgl1Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');
        $user = (string) ($request->user()?->name ?? 'SYSTEM');

        try {
            $result = $query->delete($sttRec, \is_string($maCty) ? $maCty : null, $user);
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể xoá phiếu kế toán '{$sttRec}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        return response()->json(['message' => "Đã xoá phiếu '{$sttRec}'."]);
    }

    /**
     * Luồng ghi chung cho store/update.
     */
    private function persist(Request $request, Glvchgl1Query $query, bool $isUpdate): JsonResponse
    {
        $data = $request->validate([
            'stt_rec'        => ['nullable', 'string', 'max:20'],
            'ma_ct'          => ['nullable', 'string', 'max:3'],
            'so_ct'          => ['required', 'string', 'max:12'],
            'ngay_ct'        => ['required', 'date'],
            'ngay_lct'       => ['nullable', 'date'],
            'nt_ph'          => ['nullable', 'string', 'max:3'],
            'ma_nt'          => ['nullable', 'string', 'max:3'],
            'ty_gia'         => ['nullable', 'numeric'],
            't_tien'         => ['nullable', 'numeric'],
            't_tien_nt'      => ['nullable', 'numeric'],
            't_thue_vao'     => ['nullable', 'numeric'],
            't_thue_ra'      => ['nullable', 'numeric'],
            't_thue_vao_nt'  => ['nullable', 'numeric'],
            't_thue_ra_nt'   => ['nullable', 'numeric'],
            't_tt'           => ['nullable', 'numeric'],
            't_tt_nt'        => ['nullable', 'numeric'],
            'trang_thai'     => ['nullable', 'string', 'max:3'],
            'ma_cty'         => ['nullable', 'string', 'max:3'],
            'chi_tiet'       => ['present', 'array'],
            'chi_tiet.*.tk'       => ['required_with:chi_tiet', 'string', 'max:20'],
            'chi_tiet.*.ma_nt'    => ['nullable', 'string', 'max:3'],
            'chi_tiet.*.ty_gia'   => ['nullable', 'numeric'],
            'chi_tiet.*.ma_kh'    => ['nullable', 'string', 'max:20'],
            'chi_tiet.*.dien_giai' => ['nullable', 'string', 'max:255'],
            'chi_tiet.*.ps_no'    => ['nullable', 'numeric'],
            'chi_tiet.*.ps_no_nt' => ['nullable', 'numeric'],
            'chi_tiet.*.ps_co'    => ['nullable', 'numeric'],
            'chi_tiet.*.ps_co_nt' => ['nullable', 'numeric'],
            'chi_tiet.*.nh_dk'    => ['nullable', 'string', 'max:3'],
            'chi_tiet.*.ma_ku'    => ['nullable', 'string', 'max:20'],
            'chi_tiet.*.ma_lo'    => ['nullable', 'string', 'max:20'],
            'chi_tiet.*.ma_bp'    => ['nullable', 'string', 'max:20'],
            'chi_tiet.*.ma_hd'    => ['nullable', 'string', 'max:20'],
            'chi_tiet.*.ma_phi'   => ['nullable', 'string', 'max:20'],
            'chi_tiet.*.ma_spct'  => ['nullable', 'string', 'max:20'],
        ]);

        $maCty = $data['ma_cty'] ?? null;
        $user = (string) ($request->user()?->name ?? 'SYSTEM');

        try {
            $sttRec = trim((string) ($data['stt_rec'] ?? ''));

            if ('' === $sttRec) {
                $sttRec = $query->newSttRec($maCty, $data['ma_ct'] ?? 'GL1');
                if ('' === $sttRec) {
                    return response()->json(['message' => 'Không sinh được stt_rec cho phiếu GL1.'], 422);
                }
                $data['stt_rec'] = $sttRec;
            }

            $header = $query->saveHeader($data, $maCty, $user, $isUpdate);
            if (!$header['ok']) {
                return response()->json([
                    'message' => 'Lỗi lưu header phiếu GL1.',
                    'ret'     => $header['ret'],
                ], 422);
            }

            $del = $query->deleteDetails($sttRec, $maCty);
            if (!$del['ok']) {
                return response()->json([
                    'message' => 'Lỗi xoá chi tiết cũ phiếu GL1.',
                    'ret'     => $del['ret'],
                ], 422);
            }

            $i = 0;
            foreach (array_values($data['chi_tiet'] ?? []) as $row) {
                if ('' === trim((string) ($row['tk'] ?? ''))) {
                    continue;
                }
                $i++;
                $ct = $query->insertDetail($sttRec, $i, $row, $maCty);
                if (!$ct['ok']) {
                    return response()->json([
                        'message' => "Lỗi lưu chi tiết dòng {$i} phiếu GL1.",
                        'ret'     => $ct['ret'],
                    ], 422);
                }
            }
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json([
            'message' => $isUpdate ? 'Đã cập nhật phiếu kế toán.' : 'Đã tạo phiếu kế toán.',
            'stt_rec' => $sttRec,
        ], $isUpdate ? 200 : 201);
    }
}
