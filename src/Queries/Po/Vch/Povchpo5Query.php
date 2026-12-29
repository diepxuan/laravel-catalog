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
class Povchpo5Query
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

        // Task 595 — Tìm kiếm nâng cao (frmPOVchPO5Find + frmVoucherFind).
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

        // Thông tin chi tiết → POCT5 (SP lọc `stt_rec in (select ... POCT5 where @pKeyCt)`).
        $ctFilter = "ma_cty = '" . $esc($companyCode) . "'";
        foreach ([
            'ma_kho'  => 'ma_kho',
            'ma_vt'   => 'ma_vt',
            'tk_vt'   => 'tk_vt',
            'ma_lo'   => 'ma_lo',
            'ma_hd'   => 'ma_hd',
            'ma_bp'   => 'ma_bp',
            'ma_spct' => 'ma_spct',
            'ma_phi'  => 'ma_phi',
        ] as $key => $col) {
            $val = $f($key);
            if ('' === $val) {
                continue;
            }
            $ctFilter .= " and {$col} like N'" . $esc($val) . "%'";
        }

        return AsPOFilt5::call([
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
     * Chi tiết phiếu xuất trả lại.
     *
     * @return Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $rows = AsPOGetCT5::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pStruct'  => '0',
        ]);

        // Task 602: bổ sung ton_kho từ Indmvt (asPOGetCT5 chỉ trả gia_ton,
        // cột ton của SP là CAST(0)) — đúng nguồn web Povchpo5 + PO1.
        $maVts = $rows->pluck('ma_vt')->filter()->unique()->values()->all();
        if (!empty($maVts)) {
            $ton = \Illuminate\Support\Facades\DB::connection('sqlsrv')
                ->table('Indmvt')
                ->where('ma_cty', $companyCode)
                ->whereIn('ma_vt', $maVts)
                ->pluck('ton_kho', 'ma_vt');

            $rows = $rows->map(static function ($r) use ($ton): object {
                if (!isset($r->ton_kho)) {
                    $r->ton_kho = (float) ($ton[$r->ma_vt] ?? 0);
                }

                return $r;
            });
        }

        return $rows;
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
