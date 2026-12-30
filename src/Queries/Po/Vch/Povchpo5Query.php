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
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsPOFilt5;
use Diepxuan\Simba\StoredProcedures\AsPOInsCT5;
use Diepxuan\Simba\StoredProcedures\AsPOInsPH5;
use Diepxuan\Simba\StoredProcedures\AsPODelCT5;
use Diepxuan\Simba\StoredProcedures\AsPOUpdPH5;
use Diepxuan\Simba\StoredProcedures\AsPoDelPh5;
use Illuminate\Support\Facades\DB;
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

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        return null === $first ? [] : array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    /**
     * Xoá chi tiết phiếu (asPODelCT5) — task 586.
     */
    public function deleteDetails(string $sttRec, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        AsPODelCT5::call(['pMa_cty' => $companyCode, 'pStt_rec' => trim($sttRec)]);

        return true;
    }

    /**
     * Chèn 1 dòng chi tiết PO5 (asPOInsCT5) — task 586.
     *
     * @param array<string, mixed> $row
     */
    public function insertDetail(string $sttRec, int $index, array $row, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maVt = trim((string) ($row['ma_vt'] ?? ''));
        if ('' === $maVt) {
            return false;
        }

        $soLuong = (float) ($row['so_luong'] ?? 0);
        $gia = (float) ($row['gia'] ?? 0);
        $tien = $soLuong * $gia;
        $ts = (float) ($row['ts_gtgt'] ?? 0);
        $thue = $tien * $ts / 100;

        $ret = $this->retOf(AsPOInsCT5::call([
            'pMa_cty'       => $companyCode,
            'pStt_rec'      => trim($sttRec),
            'pStt_rec0'     => sprintf('%03d', $index + 1),
            'pStt_rec_hd'   => '',
            'pStt_rec0_hd'  => '',
            'pStt_rec_pn'   => '',
            'pStt_rec0_pn'  => '',
            'pStt_rec_dh'   => '',
            'pStt_rec0_dh'  => '',
            'pSo_hd'        => trim((string) ($row['so_hd'] ?? '')),
            'pSo_pn'        => '',
            'pSo_dh'        => '',
            'pMa_vt'        => $maVt,
            'pTen_vt'       => trim((string) ($row['ten_vt'] ?? '')),
            'pTk_dt'        => '',
            'pTk_gv'        => '',
            'pTk_vt'        => '',
            'pTk_tl'        => '',
            'pTk_thue'      => '',
            'pSo_luong'     => $soLuong,
            'pDvt'          => trim((string) ($row['dvt'] ?? '')),
            'pSo_luong_qd'  => $soLuong,
            'pGia_nt'       => $gia,
            'pGia'          => $gia,
            'pTien_nt'      => $tien,
            'pTien'         => $tien,
            'pTs_gtgt'      => $ts,
            'pThue_gtgt_nt' => $thue,
            'pThue_gtgt'    => $thue,
            'pTt_nt'        => $tien + $thue,
            'pTt'           => $tien + $thue,
            'pMa_thue'      => '',
            'pMa_kho'       => trim((string) ($row['ma_kho'] ?? '')),
            'pMa_vitri'     => '',
            'pMa_lo'        => trim((string) ($row['ma_lo'] ?? '')),
            'pMa_bp'        => trim((string) ($row['ma_bp'] ?? '')),
            'pMa_hd'        => trim((string) ($row['ma_hd'] ?? '')),
            'pMa_phi'       => trim((string) ($row['ma_phi'] ?? '')),
            'pMa_spct'      => trim((string) ($row['ma_spct'] ?? '')),
        ]));

        if (0 !== $ret) {
            throw new \RuntimeException('Lỗi lưu chi tiết PO5 dòng '.($index + 1)." (pRet={$ret}).");
        }

        return true;
    }

    /**
     * Lưu phiếu PO5 (tạo/sửa) header + chi tiết — task 586.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt_rec:string,ret:int}
     */
    public function saveHeader(array $data, ?string $sttRec = null, ?string $maCty = null, string $user = ''): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maKh = trim((string) ($data['ma_kh'] ?? ''));
        if ('' === $maKh) {
            throw new \InvalidArgumentException('Thiếu `ma_kh`.');
        }
        $ngayCt = trim((string) ($data['ngay_ct'] ?? ''));
        if ('' === $ngayCt) {
            throw new \InvalidArgumentException('Thiếu `ngay_ct`.');
        }

        if (null === $sttRec || '' === $sttRec) {
            $stt = AsGetSttRec::call(['pMa_cty' => $companyCode, 'pMa_ct' => self::MA_CT]);
            $first = $stt->first();
            $sttRec = (string) (is_array($first) ? ($first['pStt_rec'] ?? '') : ($first->pStt_rec ?? ''));
            if ('' === $sttRec) {
                throw new \RuntimeException('Không sinh được stt_rec cho PO5.');
            }
            $isEdit = false;
        } else {
            $isEdit = true;
        }

        $payload = [
            'pMa_cty'      => $companyCode,
            'pStt_rec'     => $sttRec,
            'pMa_ct'       => self::MA_CT,
            'pSo_seri_mhd' => trim((string) ($data['so_seri_mhd'] ?? '')),
            'pSo_seri'     => trim((string) ($data['so_seri'] ?? '')),
            'pSo_ct'       => trim((string) ($data['so_ct'] ?? '')),
            'pNgay_ct'     => $ngayCt,
            'pNgay_lct'    => trim((string) ($data['ngay_lct'] ?? '')) !== '' ? $data['ngay_lct'] : $ngayCt,
            'pMa_kh'       => $maKh,
            'pNguoi_gd'    => trim((string) ($data['nguoi_gd'] ?? '')),
            'pTen_kh_vat'  => '',
            'pDia_chi_vat' => trim((string) ($data['dia_chi_vat'] ?? '')),
            'pMa_so_thue'  => trim((string) ($data['ma_so_thue'] ?? '')),
            'pMa_httt'     => trim((string) ($data['ma_httt'] ?? '')),
            'pHttt'        => '',
            'pTk_pt'       => trim((string) ($data['tk_pt'] ?? '')),
            'pTk_thue'     => trim((string) ($data['tk_thue'] ?? '')),
            'pDien_giai'   => trim((string) ($data['dien_giai'] ?? '')),
            'pMa_nt'       => trim((string) ($data['ma_nt'] ?? '')) !== '' ? trim((string) $data['ma_nt']) : 'VND',
            'pTy_gia'      => ((float) ($data['ty_gia'] ?? 0)) > 0 ? (float) $data['ty_gia'] : 1,
            'pT_tien'      => (float) ($data['t_tien'] ?? 0),
            'pT_tien_nt'   => (float) ($data['t_tien'] ?? 0),
            'pT_thue'      => (float) ($data['t_thue'] ?? 0),
            'pT_thue_nt'   => (float) ($data['t_thue'] ?? 0),
            'pT_tt'        => (float) ($data['t_tt'] ?? 0),
            'pT_tt_nt'     => (float) ($data['t_tt'] ?? 0),
            'pT_so_luong'  => (float) ($data['t_so_luong'] ?? 0),
            'pGia_dd'      => (float) ($data['gia_dd'] ?? 0),
            'pTrang_thai'  => '0',
            'pPost2gl'     => false,
            'pPost2in'     => false,
            'pMa_gd'       => 'PO',
            'pLUser'       => $user,
        ];

        DB::beginTransaction();
        try {
            $class = $isEdit ? AsPOUpdPH5::class : AsPOInsPH5::class;
            $ret = $this->retOf($class::call($payload));
            if (0 !== $ret) {
                throw new \RuntimeException("Lỗi lưu header PO5 (pRet={$ret}).");
            }

            $this->deleteDetails($sttRec, $maCty);

            $details = $data['details'] ?? [];
            if (\is_array($details)) {
                foreach (array_values($details) as $i => $row) {
                    $this->insertDetail($sttRec, $i, $row, $maCty);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return ['ok' => true, 'stt_rec' => $sttRec, 'ret' => 0];
    }

    /**
     * Xoá phiếu PO5 (asPoDelPh5 — tên SP mixed-case) — task 586.
     */
    public function delete(string $sttRec, ?string $maCty = null, string $user = ''): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $ret = $this->retOf(AsPoDelPh5::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pLUser'   => $user,
        ]));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá phiếu PO5 '{$sttRec}' (pRet={$ret}).");
        }

        return true;
    }

    private function retOf(mixed $res): int
    {
        $first = \is_object($res) && method_exists($res, 'first') ? $res->first() : $res;
        if (\is_array($first)) {
            return (int) ($first['pRet'] ?? $first['PRet'] ?? 0);
        }

        return (int) (is_object($first) ? ($first->pRet ?? 0) : 0);
    }
}
