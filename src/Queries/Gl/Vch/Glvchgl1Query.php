<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Gl\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLFilt1;
use Diepxuan\Simba\StoredProcedures\AsGLGetCt1;
use Illuminate\Support\Collection;

/**
 * Đọc PHIẾU KẾ TOÁN `GlPh1` (header) + `GlCt1` (chi tiết) — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Vch\Glvchgl1` và API
 * `Api\V1\Gl\Vch\Glvchgl1Controller` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web chỉ hiển thị danh sách + chọn một phiếu để xem chi tiết (`selectVoucher`),
 * không có nút thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## ⚠️ `asGLFilt1` NHẬN SQL WHERE FRAGMENT — CẨN THẬN INJECTION
 *
 * `pKeyPh` / `pKeyCt` là **đoạn SQL WHERE** (nvarchar 1000) chứ không phải tham
 * số lọc thông thường. Web tự ghép chuỗi và escape quote bằng cách nhân đôi:
 * ```php
 * $s = str_replace("'", "''", $this->pSearch);
 * $keyPh[] = "so_ct like N'%{$s}%'";
 * ```
 * Query này làm **y hệt web** — KHÔNG cho client truyền WHERE thô. `search` chỉ
 * đi vào `so_ct like N'%...%'` sau khi đã nhân đôi quote; các điều kiện còn lại
 * là hằng (`ma_cty`, `ma_ct`) lấy từ context/const.
 *
 * ## Mã chứng từ cố định `GL1`
 *
 * `Glvchgl1::$MA_CT = 'GL1'` — màn này chỉ phiếu kế toán loại `GL1`.
 *
 * ## Dữ liệu thật
 *
 * `GlPh1` = **29 dòng** (cty 001), `GlCt1` = 58 dòng. `GlCt` tổng = 811.576 dòng
 * (nhiều loại chứng từ khác).
 *
 * Nguồn dữ liệu:
 * - `asGLFilt1` (pKeyPh, pKeyCt) — danh sách
 * - `asGLGetCt1` (pMa_cty, pStt_rec, pStruct) — chi tiết
 */
final class Glvchgl1Query
{
    use ResolvesCompany;

    /** Mã chứng từ cố định — đồng bộ web `Glvchgl1::MA_CT`. */
    public const MA_CT = 'GL1';

    /**
     * Danh sách phiếu kế toán.
     *
     * @param null|string $search Tìm theo `so_ct` (LIKE `%...%`)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $keyPh = [
            "ma_cty = '" . $this->escape($companyCode) . "'",
            "ma_ct = '" . $this->escape(self::MA_CT) . "'",
        ];

        $keyword = trim((string) ($search ?? ''));

        if ('' !== $keyword) {
            // Escape quote giong web (nhan doi) — KHONG truyen WHERE tho.
            $s = $this->escape($keyword);
            $keyPh[] = "so_ct like N'%{$s}%'";
        }

        return AsGLFilt1::call([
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

        foreach ($this->list(null, $maCty) as $row) {
            if (trim((string) $this->value($row, 'stt_rec')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Chi tiết phiếu kế toán.
     *
     * @return Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsGLGetCt1::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pStruct'  => '0',
        ]);
    }

    /**
     * Nhân đôi dấu nháy đơn — escape phần `so_ct` trong WHERE.
     *
     * Lưu ý: `ProcedureCaller` cũng escape toàn bộ giá trị truyền vào (nhân đôi
     * quote lần nữa) — đúng như web. Nhờ vậy giá trị cuối cùng SP nhận được vẫn
     * là chuỗi đã escape an toàn.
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
