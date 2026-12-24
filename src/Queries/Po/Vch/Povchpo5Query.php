<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Po\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsPOFilt5;
use Diepxuan\Simba\StoredProcedures\AsPOGetCT5;
use Illuminate\Support\Collection;

/**
 * Đọc PHIẾU XUẤT TRẢ LẠI `PoPh5` + `PoCt5` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Po\Vch\Povchpo5` và API
 * `Api\V1\Po\Vch\Povchpo5Controller` đều gọi class này.
 *
 * ## ⚠️ `asPOFilt5` NHẬN SQL WHERE FRAGMENT — CẨN THẬN INJECTION
 *
 * `pKeyPh`/`pKeyCt` là đoạn SQL WHERE. Web ghép chuỗi và escape quote bằng cách
 * nhân đôi; Query này làm y hệt web, KHÔNG cho client truyền WHERE thô.
 *
 * | Điều kiện | Ý nghĩa |
 * |---|---|
 * | `ma_cty = '...'` + `ma_ct = 'PO5'` | hằng |
 * | `(so_ct like ... or so_hd like ... or ma_kh like ...)` | `?search=` |
 * | `ma_kh like '...%'` | `?ma_kh=` |
 *
 * ## Dữ liệu thật
 *
 * | SP | Số dòng |
 * |---|---:|
 * | `asPOFilt5` | **26** (cty 001) |
 * | `asPOGetCT5` | **5** |
 *
 * Nguồn dữ liệu:
 * - `asPOFilt5` (pKeyPh, pKeyCt) — danh sách header
 * - `asPOGetCT5` (pMa_cty, pStt_rec, pStruct) — chi tiết
 */
final class Povchpo5Query
{
    use ResolvesCompany;

    /** Mã chứng từ cố định — đồng bộ web `Povchpo5::MA_CT`. */
    public const MA_CT = 'PO5';

    /**
     * Danh sách phiếu xuất trả lại.
     *
     * @param null|string $search Số CT / số HĐ / mã KH
     * @param null|string $maKh   Prefix theo `ma_kh`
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

        return AsPOFilt5::call([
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
     * Chi tiết phiếu xuất trả lại.
     *
     * @return Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsPOGetCT5::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pStruct'  => '0',
        ]);
    }

    private function escape(string $value): string
    {
        return str_replace("'", "''", $value);
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
