<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\In\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINFilt3;
use Diepxuan\Simba\StoredProcedures\AsINGetCt3;
use Illuminate\Support\Collection;

/**
 * Đọc PHIẾU XUẤT ĐIỀU CHUYỂN `InPh3` (header) + `InCt3` (chi tiết) — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `In\Vch\Invchin3` và API
 * `Api\V1\In\Vch\Invchin3Controller` đều gọi class này.
 *
 * ## ⚠️ DỮ LIỆU RẤT LỚN — 22.898 DÒNG, SP MẤT 22,6 GIÂY
 *
 * | | |
 * |---|---|
 * | `asINFilt3` | **22.898 dòng** / 29 cột / **22,6s** |
 * | `InPh3` | 22.904 dòng |
 * | `InCt3` | 714.435 dòng |
 *
 * Web **chỉ hiển thị 300 dòng đầu** (slice) giữ tổng số. API **bắt buộc phân
 * trang** (`?page=&per_page=`, mặc định 50, tối đa 200 — quy ước README §6).
 * Nếu không phân trang, payload ~22.898 dòng sẽ làm app chết.
 *
 * ## ⚠️ `asINFilt3` NHẬN SQL WHERE FRAGMENT — CẨN THẬN INJECTION
 *
 * `pKeyPh`/`pKeyCt` là đoạn SQL WHERE (như `asGLFilt1`). Web ghép chuỗi và escape
 * quote bằng cách nhân đôi. Query này làm **y hệt web** — KHÔNG cho client
 * truyền WHERE thô.
 *
 * Điều kiện web dựng:
 * - `ma_cty = '...'` + `ma_ct = 'IN3'` (hằng)
 * - `search` → `(so_ct like N'%...%' or so_hd like N'%...%' or ma_kh like N'%...%')`
 * - `ma_kh` → `ma_kh like N'...%'`
 *
 * ## `asINGetCt3` CHỈ 2 THAM SỐ — KHÔNG `pStruct`
 *
 * Khác `asGLGetCt1` (3 tham số có `pStruct`), `asINGetCt3` chỉ nhận `pMa_cty` +
 * `pStt_rec`.
 *
 * Nguồn dữ liệu:
 * - `asINFilt3` (pKeyPh, pKeyCt) — danh sách header
 * - `asINGetCt3` (pMa_cty, pStt_rec) — chi tiết
 */
final class Invchin3Query
{
    use ResolvesCompany;

    /** Mã chứng từ cố định — đồng bộ web `Invchin3::MA_CT`. */
    public const MA_CT = 'IN3';

    /** Giới hạn an toàn phía web — web chỉ hiển thị 300 dòng đầu. */
    public const WEB_SLICE = 300;

    /**
     * Danh sách phiếu xuất điều chuyển (**chưa phân trang**).
     *
     * Caller (controller) phải cắt trang — xem `Invchin3Controller::index()`.
     *
     * @param null|string $search  Số CT / số HĐ / mã KH
     * @param null|string $maKh    Prefix theo `ma_kh`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maKh = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $keyPh = [
            "ma_cty = '" . $this->escape($companyCode) . "'",
            "ma_ct = '" . $this->escape(self::MA_CT) . "'",
        ];

        $keyword = trim((string) ($search ?? ''));

        if ('' !== $keyword) {
            $s = $this->escape($keyword);
            $keyPh[] = "(so_ct like N'%{$s}%' or so_hd like N'%{$s}%' or ma_kh like N'%{$s}%')";
        }

        $maKhValue = trim((string) ($maKh ?? ''));

        if ('' !== $maKhValue) {
            $s = $this->escape($maKhValue);
            $keyPh[] = "ma_kh like N'{$s}%'";
        }

        return AsINFilt3::call([
            'pKeyPh' => implode(' and ', $keyPh),
            'pKeyCt' => "ma_cty = '" . $this->escape($companyCode) . "'",
        ]);
    }

    /**
     * Một phiếu theo `stt_rec` — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findBySttRec(string $sttRec, ?string $maCty = null): ?object
    {
        $target = trim($sttRec);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list(null, null, $maCty) as $row) {
            if (trim((string) $this->value($row, 'stt_rec')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Chi tiết phiếu xuất điều chuyển.
     *
     * @return Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // asINGetCt3 chỉ 2 tham số — KHÔNG có pStruct (khác AsGLGetCt1).
        return AsINGetCt3::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
        ]);
    }

    /**
     * Nhân đôi dấu nháy đơn — escape phần `search`/`ma_kh` trong WHERE.
     */
    private function escape(string $value): string
    {
        return str_replace("'", "''", $value);
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
