<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\So\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSOGetCT4;
use Diepxuan\Simba\StoredProcedures\AsSoFilt4;
use Illuminate\Support\Collection;

/**
 * Đọc PHIẾU NHẬP HÀNG BÁN BỊ TRẢ LẠI `SoPh4` + `SoCt4` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `So\Vch\Sovchso4` và API
 * `Api\V1\So\Vch\Sovchso4Controller` đều gọi class này.
 *
 * ## ⚠️ 4.127 DÒNG — BẮT BUỘC PHÂN TRANG
 *
 * | | |
 * |---|---|
 * | `asSoFilt4` | **4.127 dòng** / 64 cột |
 * | `asSOGetCT4` | 2 dòng / 76 cột |
 *
 * API **bắt buộc** `?page=&per_page=` (mặc định 50, tối đa 200 — README §6).
 *
 * ## ⚠️ `asSoFilt4` NHẬN SQL WHERE FRAGMENT — CẨN THẬN INJECTION
 *
 * `pKeyPh`/`pKeyCt` là đoạn SQL WHERE. Web ghép chuỗi và escape quote bằng cách
 * nhân đôi; Query này làm y hệt web, KHÔNG cho client truyền WHERE thô.
 *
 * | Điều kiện | Ý nghĩa |
 * |---|---|
 * | `ma_cty = '...'` + `ma_ct = 'SO4'` | hằng |
 * | `(so_ct like ... or so_hd like ... or ma_kh like ...)` | `?search=` |
 * | `ma_kh like '...%'` | `?ma_kh=` |
 *
 * Nguồn dữ liệu:
 * - `asSoFilt4` (pKeyPh, pKeyCt) — danh sách header
 * - `asSOGetCT4` (pMa_cty, pStt_rec, pStruct) — chi tiết
 */
class Sovchso4Query
{
    use ResolvesCompany;

    /** Mã chứng từ cố định — đồng bộ web `Sovchso4::MA_CT`. */
    public const MA_CT = 'SO4';

    /**
     * Danh sách phiếu nhập hàng bán bị trả lại (**chưa phân trang**).
     *
     * @param null|string $search Số CT / số HĐ / mã KH
     * @param null|string $maKh   Prefix theo `ma_kh`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(array|string|null $filters = null, ?string $maKh = null, ?string $maCty = null): Collection
    {
        // Tương thích signature cũ: list(?string $search, ?string $maKh, ?string $maCty).
        if (\is_string($filters) || null === $filters) {
            $filters = [
                'search' => $filters,
                'ma_kh'  => $maKh,
            ];
        }

        $companyCode = $this->resolveCompanyCode($maCty ?? ($filters['ma_cty'] ?? null));
        $this->assertCompanyAccess($companyCode);

        $f = static fn (string $k): string => trim((string) ($filters[$k] ?? ''));
        $esc = fn (string $v): string => $this->escape($v);

        $keyPh = [
            "ma_cty = '" . $esc($companyCode) . "'",
            "ma_ct = '" . $esc(self::MA_CT) . "'",
        ];

        $keyword = $f('search');
        if ('' !== $keyword) {
            $s = $esc($keyword);
            $keyPh[] = "(so_ct like N'%{$s}%' or so_hd like N'%{$s}%' or ma_kh like N'%{$s}%')";
        }

        if ('' !== $f('ma_kh')) {
            $keyPh[] = "ma_kh like N'" . $esc($f('ma_kh')) . "%'";
        }

        // Task 596 — Tìm kiếm nâng cao (frmSoVchSO4Find + frmVoucherFind).
        if ('' !== $f('ngay_ct1')) {
            $keyPh[] = "ngay_ct >= '" . $esc($f('ngay_ct1')) . "'";
        }
        if ('' !== $f('ngay_ct2')) {
            $keyPh[] = "ngay_ct <= '" . $esc($f('ngay_ct2')) . " 23:59:59'";
        }

        if ('' !== $f('so_ct1') && '' !== $f('so_ct2')) {
            $keyPh[] = "(so_ct between N'" . $esc($f('so_ct1')) . "' and N'" . $esc($f('so_ct2')) . "')";
        } elseif ('' !== $f('so_ct1')) {
            $keyPh[] = "so_ct >= N'" . $esc($f('so_ct1')) . "'";
        } elseif ('' !== $f('so_ct2')) {
            $keyPh[] = "so_ct <= N'" . $esc($f('so_ct2')) . "'";
        }

        if ('' !== $f('so_tien1') && '' !== $f('so_tien2')) {
            $keyPh[] = '(t_tt_nt between ' . (float) $f('so_tien1') . ' and ' . (float) $f('so_tien2') . ')';
        } elseif ('' !== $f('so_tien1')) {
            $keyPh[] = 't_tt_nt >= ' . (float) $f('so_tien1');
        } elseif ('' !== $f('so_tien2')) {
            $keyPh[] = 't_tt_nt <= ' . (float) $f('so_tien2');
        }

        if ('' !== $f('ma_httt')) {
            $keyPh[] = "ma_httt like N'" . $esc($f('ma_httt')) . "%'";
        }
        if ('' !== $f('nguoi_gd')) {
            $keyPh[] = "nguoi_gd like N'%" . $esc($f('nguoi_gd')) . "%'";
        }
        if ('' !== $f('dien_giai')) {
            $keyPh[] = "dien_giai like N'%" . $esc($f('dien_giai')) . "%'";
        }

        // Thông tin chi tiết → SOCT4 (SP lọc `stt_rec in (select ... SOCT4 where @pKeyCt)`).
        $ctFilter = "ma_cty = '" . $esc($companyCode) . "'";
        foreach ([
            'ma_lo'   => 'ma_lo',
            'tk_tl'   => 'tk_tl',
            'tk_gv'   => 'tk_gv',
            'ma_nvkd' => 'ma_nvkd',
            'ma_vt'   => 'ma_vt',
            'ma_hd'   => 'ma_hd',
            'ma_kho'  => 'ma_kho',
            'tk_vt'   => 'tk_vt',
            'ma_bp'   => 'ma_bp',
        ] as $key => $col) {
            $val = $f($key);
            if ('' === $val) {
                continue;
            }
            $ctFilter .= " and {$col} like N'" . $esc($val) . "%'";
        }

        return AsSoFilt4::call([
            'pKeyPh' => implode(' and ', $keyPh),
            'pKeyCt' => $ctFilter,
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
     * Chi tiết phiếu nhập hàng bán trả lại.
     *
     * @return Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSOGetCT4::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pStruct'  => '0',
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
