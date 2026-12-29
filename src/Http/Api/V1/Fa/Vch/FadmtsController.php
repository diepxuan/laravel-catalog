<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Vch\FadmtsResource;
use Diepxuan\Catalog\Queries\Fa\Vch\FadmtsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API SỔ TÀI SẢN CỐ ĐỊNH — **READ-ONLY**, đối xứng 1-1 với web `Fa\Vch\Fadmts`.
 *
 * | Web                      | API                                  |
 * |--------------------------|--------------------------------------|
 * | `Fa\Vch\Fadmts`          | `Api\V1\Fa\Vch\FadmtsController`     |
 * | route `fa.vch.fadmts`    | route `api.v1.fa.vch.fadmts`         |
 * | uri `/simba/fa/vch/fadmts` | uri `/api/v1/fa/vch/fadmts`        |
 * | Cùng gọi `Queries\Fa\Vch\FadmtsQuery`                                |
 *
 * ## ĐỌC + GHI (Task 591)
 *
 * Web `Fa\Vch\Fadmts` chỉ đọc (task 473); web `Fa\Vch\FadmtsEdit` (task 591)
 * thêm màn hình Mới/Sửa/Xoá. API đối xứng: POST (asFaInsDMTS), PUT
 * (asFaUpdDMTS), DELETE (asFaDelDMTS). ⚠️ GHI DỮ LIỆU THẬT (cty 002).
 *
 * ## ⚠️ DỮ LIỆU CHỈ CÓ Ở CÔNG TY 002
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **0** |
 * | 002 | **1** (TS001) |
 *
 * App cần gửi `X-Company-Id: 002` để thấy dữ liệu.
 *
 * Endpoint:
 * - GET    /api/v1/fa/vch/fadmts          danh sách (`?search=`)
 * - GET    /api/v1/fa/vch/fadmts/{ma_ts}  chi tiết
 * - POST   /api/v1/fa/vch/fadmts          thêm mới (asFaInsDMTS, 56 param)
 * - PUT    /api/v1/fa/vch/fadmts/{ma_ts}  cập nhật (asFaUpdDMTS, 56 param)
 * - DELETE /api/v1/fa/vch/fadmts/{ma_ts}  xoá (asFaDelDMTS)
 */
class FadmtsController
{
    /**
     * GET /api/v1/fa/vch/fadmts
     */
    public function index(Request $request, FadmtsQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return FadmtsResource::collection(
            $query->list(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/fa/vch/fadmts/{ma_ts}
     */
    public function show(string $maTs, Request $request, FadmtsQuery $query): JsonResponse|FadmtsResource
    {
        $maCty = $request->query('ma_cty');

        $row = $query->findByCode(
            $maTs,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy tài sản cố định '{$maTs}'.",
            ], 404);
        }

        return new FadmtsResource($row);
    }

    /**
     * POST /api/v1/fa/vch/fadmts
     *
     * Thêm tài sản cố định — `asFaInsDMTS` (56 param, pCUser).
     * Đối xứng web `FadmtsEdit::submit()` (mode create). ⚠️ GHI THẬT (cty 002).
     */
    public function store(Request $request, FadmtsQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);
        $user = (string) ($request->user()?->name ?? 'SYSTEM');

        try {
            $result = $query->save($data, $data['ma_cty'] ?? null, $user, false);
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => 'Không thể thêm tài sản cố định.',
                'ret'     => $result['ret'],
            ], 422);
        }

        return response()->json([
            'message' => 'Đã thêm tài sản cố định.',
            'ma_ts'   => $result['ma_ts'],
        ], 201);
    }

    /**
     * PUT/PATCH /api/v1/fa/vch/fadmts/{ma_ts}
     *
     * Sửa tài sản cố định — `asFaUpdDMTS` (56 param, pLUser).
     * Đối xứng web `FadmtsEdit::submit()` (mode edit). ⚠️ GHI THẬT.
     */
    public function update(Request $request, string $maTs, FadmtsQuery $query): JsonResponse
    {
        $request->merge(['ma_ts' => $maTs]);
        $data = $this->validatePayload($request);
        $user = (string) ($request->user()?->name ?? 'SYSTEM');

        try {
            $result = $query->save($data, $data['ma_cty'] ?? null, $user, true);
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể cập nhật tài sản cố định '{$maTs}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        return response()->json(['message' => "Đã cập nhật tài sản cố định '{$maTs}'."]);
    }

    /**
     * DELETE /api/v1/fa/vch/fadmts/{ma_ts}
     *
     * Xoá tài sản cố định — `asFaDelDMTS`. SP xoá cả `FaDmTs1`, `FaDmLk`, `FaDtSd`.
     * Đối xứng web `FadmtsEdit::deleteRecord()`. ⚠️ XOÁ THẬT.
     */
    public function destroy(string $maTs, Request $request, FadmtsQuery $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        try {
            $result = $query->delete($maTs, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể xoá tài sản cố định '{$maTs}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        return response()->json(['message' => "Đã xoá tài sản cố định '{$maTs}'."]);
    }

    /**
     * Validate payload cho store/update — 36 field web `FadmtsEdit`.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_ts'       => ['required', 'string', 'max:20'],
            'ten_ts'      => ['required', 'string', 'max:100'],
            'dvt'         => ['nullable', 'string', 'max:20'],
            'so_luong'    => ['nullable', 'numeric'],
            'nha_cc'      => ['nullable', 'string', 'max:100'],
            'nuoc_sx'     => ['nullable', 'string', 'max:50'],
            'nam_sx'      => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'ngay_dvsd'   => ['nullable', 'date'],
            'cong_suat'   => ['nullable', 'string', 'max:50'],
            'ma_bpsd'     => ['nullable', 'string', 'max:20'],
            'ma_spct'     => ['nullable', 'string', 'max:20'],
            'ma_phi'      => ['nullable', 'string', 'max:20'],
            'tk_ts'       => ['nullable', 'string', 'max:20'],
            'tk_kh'       => ['nullable', 'string', 'max:20'],
            'tk_cp'       => ['nullable', 'string', 'max:20'],
            'ma_nhts1'    => ['nullable', 'string', 'max:20'],
            'ma_nhts2'    => ['nullable', 'string', 'max:20'],
            'ma_nhts3'    => ['nullable', 'string', 'max:20'],
            'ma_tg_ts'    => ['nullable', 'string', 'max:20'],
            'so_ct'       => ['nullable', 'string', 'max:20'],
            'ngay_ct'     => ['required', 'date'],
            'ngay_tang'   => ['nullable', 'date'],
            'ma_giam_ts'  => ['nullable', 'string', 'max:20'],
            'ngay_giam'   => ['nullable', 'date'],
            'ngay_gt_cl'  => ['nullable', 'date'],
            'ngay_bdkh'   => ['nullable', 'date'],
            'ngay_tkh'    => ['nullable', 'date'],
            'ngay_dc'     => ['nullable', 'date'],
            'ld_dc'       => ['nullable', 'string', 'max:100'],
            'tinh_kh'     => ['nullable', 'integer', 'min:0', 'max:1'],
            'st_kh'       => ['nullable', 'integer', 'min:0'],
            'tl_kh'       => ['nullable', 'numeric'],
            'ng_gia_n1'   => ['nullable', 'numeric'],
            'ng_gia_n2'   => ['nullable', 'numeric'],
            'ng_gia_n3'   => ['nullable', 'numeric'],
            'ng_gia_n4'   => ['nullable', 'numeric'],
            't_ng_gia'    => ['nullable', 'numeric'],
            'gt_kh_n1'    => ['nullable', 'numeric'],
            'gt_kh_n2'    => ['nullable', 'numeric'],
            'gt_kh_n3'    => ['nullable', 'numeric'],
            'gt_kh_n4'    => ['nullable', 'numeric'],
            't_gt_kh'     => ['nullable', 'numeric'],
            'gt_cl_n1'    => ['nullable', 'numeric'],
            'gt_cl_n2'    => ['nullable', 'numeric'],
            'gt_cl_n3'    => ['nullable', 'numeric'],
            'gt_cl_n4'    => ['nullable', 'numeric'],
            't_gt_cl'     => ['nullable', 'numeric'],
            'kh_th_n1'    => ['nullable', 'numeric'],
            'kh_th_n2'    => ['nullable', 'numeric'],
            'kh_th_n3'    => ['nullable', 'numeric'],
            'kh_th_n4'    => ['nullable', 'numeric'],
            't_kh_th'     => ['nullable', 'numeric'],
            'sua_kh'      => ['nullable', 'string', 'max:3'],
            'ma_cty'      => ['nullable', 'string', 'max:3'],
        ]);
    }
}
