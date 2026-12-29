<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Api\V1\In\Vch;

use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin3DetailResource;
use Diepxuan\Catalog\Http\Resources\V1\In\Vch\Invchin3Resource;
use Diepxuan\Catalog\Queries\In\Vch\Invchin3Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API PHIẾU XUẤT ĐIỀU CHUYỂN — đối xứng 1-1 với web `In\Vch\Invchin3` (đọc)
 * + `In\Vch\Invchin3Edit` (Task 590: Mới/Sửa/Xoá).
 *
 * | Web                        | API                                  |
 * |----------------------------|--------------------------------------|
 * | `In\Vch\Invchin3`          | `Api\V1\In\Vch\Invchin3Controller`   |
 * | route `in.vch.invchin3`    | route `api.v1.in.vch.invchin3`       |
 * | uri `/simba/in/vch/invchin3` | uri `/api/v1/in/vch/invchin3`     |
 * | Cùng gọi `Queries\In\Vch\Invchin3Query`                              |
 *
 * ## GHI (Task 590)
 *
 * `POST` tạo phiếu (asINInsPH3 + asINInsCT3), `PUT/PATCH` sửa (asINUpdPH3 +
 * xoá & ghi lại chi tiết), `DELETE` xoá (asINDelPH3). ⚠️ GHI DỮ LIỆU THẬT.
 *
 * ## ⚠️ BẮT BUỘC PHÂN TRANG — 22.898 dòng, SP mất 22,6 giây
 *
 * `asINFilt3` trả **22.898 dòng** (bảng `InPh3` 22.904 dòng). Web chỉ hiển thị
 * **300 dòng đầu**. API **bắt buộc** `?page=&per_page=` (mặc định 50, tối đa
 * 200 — quy ước README §6).
 *
 * ## Tìm kiếm nâng cao (Task 598)
 *
 * 17 tiêu chí: header `ngay_ct1/2`, `so_ct1/2`, `so_tien1/2`, `ma_kh`, `ma_gd`,
 * `nguoi_gd`, `dien_giai` (INPH3) + chi tiết `ma_khox`, `ma_khon`, `ma_lo`,
 * `ma_vt`, `tk_no`, `tk_vt`, `ma_hd`, `ma_bp`, `ma_phi`, `ma_spct` (INCT3).
 * Query dựng `pKeyPh`/`pKeyCt` bằng `escape()` (không raw client WHERE).
 *
 * ## Master-detail — 3 endpoint
 *
 * | Method | Endpoint | Nội dung |
 * |---|---|---|
 * | GET | `/api/v1/in/vch/invchin3` | danh sách (**phân trang**) |
 * | GET | `/api/v1/in/vch/invchin3/{stt_rec}` | header chi tiết |
 * | GET | `/api/v1/in/vch/invchin3/{stt_rec}/details` | dòng chi tiết |
 *
 * ## ⚠️ `asINFilt3` nhận SQL WHERE fragment — KHÔNG truyền thô
 *
 * Query tự dựng WHERE và escape quote giống web. Xem `Invchin3Query`.
 */
class Invchin3Controller
{
    /** Số dòng mặc định mỗi trang (quy ước docs/api/README.md §6). */
    private const PER_PAGE_DEFAULT = 50;

    /** Số dòng tối đa mỗi trang. */
    private const PER_PAGE_MAX = 200;

    /** Sub-resource: sinh route `GET .../{id}/details` tự động. */
    public const SUB_RESOURCES = [
        'details' => 'details',
    ];

    /**
     * GET /api/v1/in/vch/invchin3
     */
    public function index(Request $request, Invchin3Query $query): JsonResponse
    {
        $validated = $request->validate([
            'page'      => ['nullable', 'integer', 'min:1'],
            'per_page'  => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'search'    => ['nullable', 'string', 'max:100'],
            'ma_kh'     => ['nullable', 'string', 'max:20'],
            'ma_cty'    => ['nullable', 'string', 'max:3'],
            // Task 598 — 17 tiêu chí tìm kiếm nâng cao (frmInVchIN3Find).
            'ngay_ct1'  => ['nullable', 'date'],
            'ngay_ct2'  => ['nullable', 'date', 'after_or_equal:ngay_ct1'],
            'so_ct1'    => ['nullable', 'string', 'max:20'],
            'so_ct2'    => ['nullable', 'string', 'max:20'],
            'so_tien1'  => ['nullable', 'numeric'],
            'so_tien2'  => ['nullable', 'numeric'],
            'ma_gd'     => ['nullable', 'string', 'max:10'],
            'nguoi_gd'  => ['nullable', 'string', 'max:50'],
            'dien_giai' => ['nullable', 'string', 'max:255'],
            'ma_khox'   => ['nullable', 'string', 'max:20'],
            'ma_khon'   => ['nullable', 'string', 'max:20'],
            'ma_lo'     => ['nullable', 'string', 'max:20'],
            'ma_vt'     => ['nullable', 'string', 'max:20'],
            'tk_no'     => ['nullable', 'string', 'max:20'],
            'tk_vt'     => ['nullable', 'string', 'max:20'],
            'ma_hd'     => ['nullable', 'string', 'max:20'],
            'ma_bp'     => ['nullable', 'string', 'max:20'],
            'ma_phi'    => ['nullable', 'string', 'max:20'],
            'ma_spct'   => ['nullable', 'string', 'max:20'],
        ]);

        $page    = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);

        $rows = $query->list($validated);

        $total  = $rows->count();
        $offset = ($page - 1) * $perPage;
        $paged  = $rows->slice($offset, $perPage)->values();

        return response()->json([
            'data'    => Invchin3Resource::collection($paged)->resolve($request),
            'meta'    => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    /**
     * GET /api/v1/in/vch/invchin3/{stt_rec}
     */
    public function show(string $sttRec, Request $request, Invchin3Query $query): JsonResponse|Invchin3Resource
    {
        $maCty = $request->query('ma_cty');

        $row = $query->findBySttRec(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy phiếu xuất điều chuyển '{$sttRec}'.",
            ], 404);
        }

        return new Invchin3Resource($row);
    }

    /**
     * GET /api/v1/in/vch/invchin3/{stt_rec}/details
     */
    public function details(string $sttRec, Request $request, Invchin3Query $query): JsonResponse
    {
        $maCty = $request->query('ma_cty');

        $rows = $query->details(
            $sttRec,
            \is_string($maCty) ? $maCty : null,
        );

        // Web cat 300 dong dau (du lieu len toi 714.435 dong).
        $total  = $rows->count();
        $paged  = $rows->slice(0, Invchin3Query::WEB_SLICE)->values();

        return response()->json([
            'data' => Invchin3DetailResource::collection($paged)->resolve($request),
            'meta' => [
                'total' => $total,
                'shown' => $paged->count(),
            ],
        ]);
    }

    /**
     * POST /api/v1/in/vch/invchin3
     *
     * Tạo phiếu xuất điều chuyển: sinh `stt_rec` (nếu trống) → ghi header
     * (`asINInsPH3`) → ghi từng dòng chi tiết (`asINInsCT3`).
     * Đối xứng web `Invchin3Edit::submit()` (mode create).
     *
     * ⚠️ GHI DỮ LIỆU THẬT (`InPh3` + `InCt3`).
     */
    public function store(Request $request, Invchin3Query $query): JsonResponse
    {
        return $this->persist($request, $query, false);
    }

    /**
     * PUT/PATCH /api/v1/in/vch/invchin3/{stt_rec}
     *
     * Sửa phiếu: `asINUpdPH3` → xoá toàn bộ chi tiết cũ (`asINDelCt3`) →
     * ghi lại `chi_tiet`. Đối xứng web `Invchin3Edit::submit()` (mode edit).
     *
     * ⚠️ GHI DỮ LIỆU THẬT.
     */
    public function update(Request $request, string $sttRec, Invchin3Query $query): JsonResponse
    {
        $request->merge(['stt_rec' => $sttRec]);

        return $this->persist($request, $query, true);
    }

    /**
     * DELETE /api/v1/in/vch/invchin3/{stt_rec}
     *
     * Xoá cả phiếu — `asINDelPH3` (pMa_cty, pStt_rec, pLUser).
     * Đối xứng web `Invchin3Edit::deleteVoucher()`. ⚠️ XOÁ THẬT.
     */
    public function destroy(string $sttRec, Request $request, Invchin3Query $query): JsonResponse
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
                'message' => "Không thể xoá phiếu IN3 '{$sttRec}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        return response()->json(['message' => "Đã xoá phiếu '{$sttRec}'."]);
    }

    /**
     * Luồng ghi chung cho store/update — validate header + chi_tiet, gọi SP.
     */
    private function persist(Request $request, Invchin3Query $query, bool $isUpdate): JsonResponse
    {
        $data = $request->validate([
            'stt_rec'      => ['nullable', 'string', 'max:20'],
            'ma_ct'        => ['nullable', 'string', 'max:3'],
            'ma_gd'        => ['nullable', 'string', 'max:3'],
            'ngay_ct'      => ['required', 'date'],
            'ngay_lct'     => ['nullable', 'date'],
            'so_ct'        => ['nullable', 'string', 'max:20'],
            'so_pn'        => ['nullable', 'string', 'max:20'],
            'ma_kh'        => ['required', 'string', 'max:20'],
            'ten_kh'       => ['nullable', 'string', 'max:100'],
            'dia_chi'      => ['nullable', 'string', 'max:255'],
            'nguoi_gd'     => ['nullable', 'string', 'max:50'],
            'dien_giai'    => ['nullable', 'string', 'max:255'],
            'ma_nx'        => ['nullable', 'string', 'max:20'],
            'ma_nt'        => ['nullable', 'string', 'max:3'],
            'ty_gia'       => ['nullable', 'numeric'],
            't_tien'       => ['nullable', 'numeric'],
            't_tien_nt'    => ['nullable', 'numeric'],
            't_so_luong'   => ['nullable', 'numeric'],
            'px_gdd'       => ['nullable', 'integer', 'in:0,1'],
            'trang_thai'   => ['nullable', 'string', 'max:3'],
            'ma_cty'       => ['nullable', 'string', 'max:3'],
            'chi_tiet'     => ['present', 'array'],
            'chi_tiet.*.ma_vt'    => ['required_with:chi_tiet', 'string', 'max:20'],
            'chi_tiet.*.ten_vt'   => ['nullable', 'string', 'max:100'],
            'chi_tiet.*.dvt'      => ['nullable', 'string', 'max:20'],
            'chi_tiet.*.ma_khon'  => ['nullable', 'string', 'max:20'],
            'chi_tiet.*.ma_khox'  => ['nullable', 'string', 'max:20'],
            'chi_tiet.*.ma_vitri' => ['nullable', 'string', 'max:20'],
            'chi_tiet.*.so_luong' => ['nullable', 'numeric'],
            'chi_tiet.*.gia'      => ['nullable', 'numeric'],
            'chi_tiet.*.tk_vt'    => ['nullable', 'string', 'max:20'],
            'chi_tiet.*.tk_no'    => ['nullable', 'string', 'max:20'],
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
                $sttRec = $query->newSttRec($maCty, $data['ma_ct'] ?? 'IN3');
                if ('' === $sttRec) {
                    return response()->json(['message' => 'Không sinh được stt_rec cho phiếu IN3.'], 422);
                }
                $data['stt_rec'] = $sttRec;
            }

            $header = $query->saveHeader($data, $maCty, $user, $isUpdate);
            if (!$header['ok']) {
                return response()->json([
                    'message' => 'Lỗi lưu header phiếu IN3.',
                    'ret'     => $header['ret'],
                ], 422);
            }

            // Sửa: xoá chi tiết cũ trước khi ghi lại (giống web).
            if ($isUpdate) {
                $del = $query->deleteDetails($sttRec, $maCty);
                if (!$del['ok']) {
                    return response()->json([
                        'message' => 'Lỗi xoá chi tiết cũ phiếu IN3.',
                        'ret'     => $del['ret'],
                    ], 422);
                }
            }

            $i = 0;
            foreach (array_values($data['chi_tiet'] ?? []) as $row) {
                if ('' === trim((string) ($row['ma_vt'] ?? ''))) {
                    continue;
                }
                $i++;
                $ct = $query->insertDetail($sttRec, $i, $row, $maCty);
                if (!$ct['ok']) {
                    return response()->json([
                        'message' => "Lỗi lưu chi tiết dòng {$i} phiếu IN3.",
                        'ret'     => $ct['ret'],
                    ], 422);
                }
            }
        } catch (\InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json([
            'message' => $isUpdate ? 'Đã cập nhật phiếu xuất điều chuyển.' : 'Đã tạo phiếu xuất điều chuyển.',
            'stt_rec' => $sttRec,
        ], $isUpdate ? 200 : 201);
    }
}
