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
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsSOGetCT4;
use Diepxuan\Simba\StoredProcedures\AsSOInsCT4;
use Diepxuan\Simba\StoredProcedures\AsSOInsPH4;
use Diepxuan\Simba\StoredProcedures\AsSODelCT4;
use Diepxuan\Simba\StoredProcedures\AsSODelPH4;
use Diepxuan\Simba\StoredProcedures\AsSOUpdPH4;
use Diepxuan\Simba\StoredProcedures\AsSoFilt4;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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

    /**
     * Lưu phiếu SO4 (tạo mới hoặc sửa) — master-detail (task 587).
     *
     * @param array<string, mixed> $data  header + 'details' (list dòng)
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
                throw new \RuntimeException('Không sinh được stt_rec cho SO4.');
            }
            $isEdit = false;
        } else {
            $isEdit = true;
        }

        $payload = [
            'pMa_cty'      => $companyCode,
            'pStt_rec'     => $sttRec,
            'pMa_ct'       => self::MA_CT,
            'pMa_gd'       => 'SO',
            'pSo_seri_mhd' => trim((string) ($data['so_seri_mhd'] ?? '')),
            'pSo_seri'     => trim((string) ($data['so_seri'] ?? '')),
            'pSo_hd'       => trim((string) ($data['so_hd'] ?? '')),
            'pSo_ct'       => trim((string) ($data['so_ct'] ?? '')),
            'pNgay_ct'     => $ngayCt,
            'pNgay_lct'    => trim((string) ($data['ngay_lct'] ?? '')) !== '' ? $data['ngay_lct'] : $ngayCt,
            'pNgay_hd'     => trim((string) ($data['ngay_hd'] ?? '')) !== '' ? $data['ngay_hd'] : null,
            'pMa_kh'       => $maKh,
            'pTen_kh_vat'  => trim((string) ($data['ten_kh_vat'] ?? '')),
            'pDia_chi_vat' => trim((string) ($data['dia_chi_vat'] ?? '')),
            'pMa_so_thue'  => trim((string) ($data['ma_so_thue'] ?? '')),
            'pNguoi_gd'    => trim((string) ($data['nguoi_gd'] ?? '')),
            'pDien_giai'   => trim((string) ($data['dien_giai'] ?? '')),
            'pMa_nt'       => trim((string) ($data['ma_nt'] ?? '')) !== '' ? trim((string) $data['ma_nt']) : 'VND',
            'pTy_gia'      => ((float) ($data['ty_gia'] ?? 0)) > 0 ? (float) $data['ty_gia'] : 1,
            'pMa_httt'     => trim((string) ($data['ma_httt'] ?? '')),
            'pTk_pt'       => trim((string) ($data['tk_pt'] ?? '')),
            'pTk_thue'     => trim((string) ($data['tk_thue'] ?? '')),
            'pTk_ck_ds'    => '',
            'pHan_ck'      => 0,
            'pTl_ck'       => 0,
            'pHan_tt'      => 0,
            'pLs_qh'       => 0,
            'pGia_tb'      => (float) ($data['gia_tb'] ?? 0),
            'pSua_tien'    => false,
            'pSua_ck'      => false,
            'pSua_thue'    => false,
            'pSo_pn'       => '',
            'pNgay_pn'     => null,
            'pDia_chi_pn'  => '',
            'pNguoi_gd_pn' => '',
            'pTel_pn'      => '',
            'pDien_giai_pn' => '',
            'pT_tien2'     => 0,
            'pT_tien_nt2'  => 0,
            'pT_thue'      => (float) ($data['t_thue'] ?? 0),
            'pT_thue_nt'   => (float) ($data['t_thue'] ?? 0),
            'pkht_tain'    => false,
            'pT_ck'        => (float) ($data['t_ck'] ?? 0),
            'pT_ck_nt'     => (float) ($data['t_ck'] ?? 0),
            'pT_ck_ds'     => 0,
            'pT_ck_ds_nt'  => 0,
            'pT_tt'        => (float) ($data['t_tt'] ?? 0),
            'pT_tt_nt'     => (float) ($data['t_tt'] ?? 0),
            'pT_so_luong'  => (float) ($data['t_so_luong'] ?? 0),
            'pT_tien'      => (float) ($data['t_tien'] ?? 0),
            'pT_tien_nt'   => (float) ($data['t_tien'] ?? 0),
            'pTao_tu_hd'   => false,
            'pTrang_thai'  => '0',
            'pPost2gl'     => false,
            'pPost2in'     => false,
            'pLUser'       => $user,
        ];

        DB::beginTransaction();
        try {
            $class = $isEdit ? AsSOUpdPH4::class : AsSOInsPH4::class;
            $res = $class::call($payload);
            $ret = $this->retOf($res);
            if (0 !== $ret) {
                throw new \RuntimeException("Lỗi lưu header SO4 (pRet={$ret}).");
            }

            AsSODelCT4::call(['pMa_cty' => $companyCode, 'pStt_rec' => $sttRec]);

            $details = $data['details'] ?? [];
            if (\is_array($details)) {
                foreach (array_values($details) as $i => $row) {
                    $maVt = trim((string) ($row['ma_vt'] ?? ''));
                    if ('' === $maVt) {
                        continue;
                    }

                    $soLuong = (float) ($row['so_luong'] ?? 0);
                    $gia = (float) ($row['gia'] ?? 0);
                    $tien = $soLuong * $gia;
                    $tlCk = (float) ($row['tl_ck'] ?? 0);
                    $tienCk = $tien * $tlCk / 100;
                    $ts = (float) ($row['ts_gtgt'] ?? 0);
                    $thue = ($tien - $tienCk) * $ts / 100;

                    $ctRet = $this->retOf(AsSOInsCT4::call([
                        'pMa_cty'       => $companyCode,
                        'pStt_rec'      => $sttRec,
                        'pStt_rec0'     => sprintf('%03d', $i + 1),
                        'pStt_rec_dh'   => '',
                        'pStt_rec0_dh'  => '',
                        'pStt_rec_px'   => '',
                        'pStt_rec0_px'  => '',
                        'pStt_rec_hd'   => '',
                        'pStt_rec0_hd'  => '',
                        'pSo_dh'        => '',
                        'pSo_px'        => '',
                        'pSo_hd'        => '',
                        'pMa_vt'        => $maVt,
                        'pTen_vt'       => trim((string) ($row['ten_vt'] ?? '')),
                        'pDvt'          => trim((string) ($row['dvt'] ?? '')),
                        'pSo_luong'     => $soLuong,
                        'pSo_luong_qd'  => $soLuong,
                        'pGia_nt2'      => $gia,
                        'pGia2'         => $gia,
                        'pTien_nt2'     => $tien,
                        'pTien2'        => $tien,
                        'pTl_ck'        => $tlCk,
                        'pTien_ck_nt'   => $tienCk,
                        'pTien_ck'      => $tienCk,
                        'pCk_ds'        => 0,
                        'pCk_ds_nt'     => 0,
                        'pTs_gtgt'      => $ts,
                        'pThue_gtgt_nt' => $thue,
                        'pThue_gtgt'    => $thue,
                        'pTt_nt'        => $tien - $tienCk + $thue,
                        'pTt'           => $tien - $tienCk + $thue,
                        'pTk_pt'        => '',
                        'pTk_thue'      => '',
                        'ptk_tl'        => '',
                        'pTk_gv'        => trim((string) ($row['tk_gv'] ?? '')),
                        'pTk_vt'        => trim((string) ($row['tk_vt'] ?? '')),
                        'pTk_ck'        => '',
                        'pGia_nt'       => $gia,
                        'pGia'          => $gia,
                        'pTien_nt'      => $tien,
                        'pTien'         => $tien,
                        'pKhuyen_mai'   => 0,
                        'pTra_ck'       => 0,
                        'pMa_kho'       => trim((string) ($row['ma_kho'] ?? '')),
                        'pMa_vitri'     => '',
                        'pMa_lo'        => trim((string) ($row['ma_lo'] ?? '')),
                        'pMa_bp'        => trim((string) ($row['ma_bp'] ?? '')),
                        'pMa_hd'        => trim((string) ($row['ma_hd'] ?? '')),
                        'pMa_phi'       => trim((string) ($row['ma_phi'] ?? '')),
                        'pMa_spct'      => trim((string) ($row['ma_spct'] ?? '')),
                        'pMa_nvkd'      => trim((string) ($row['ma_nvkd'] ?? '')),
                    ]));
                    if (0 !== $ctRet) {
                        throw new \RuntimeException('Lỗi lưu chi tiết SO4 dòng '.($i + 1)." (pRet={$ctRet}).");
                    }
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
     * Xoá phiếu SO4 (asSODelPH4) — task 587.
     */
    public function delete(string $sttRec, ?string $maCty = null, string $user = ''): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsSODelPH4::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pLUser'   => $user,
        ]);
        $ret = $this->retOf($res);
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá phiếu SO4 '{$sttRec}' (pRet={$ret}).");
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

    /**
     * Xoá toàn bộ chi tiết của phiếu (trước khi chèn lại) — task 587.
     */
    public function deleteDetails(string $sttRec, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        AsSODelCT4::call(['pMa_cty' => $companyCode, 'pStt_rec' => trim($sttRec)]);

        return true;
    }

    /**
     * Chèn 1 dòng chi tiết SO4 (asSOInsCT4) — task 587.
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
        $tlCk = (float) ($row['tl_ck'] ?? 0);
        $tienCk = $tien * $tlCk / 100;
        $ts = (float) ($row['ts_gtgt'] ?? 0);
        $thue = ($tien - $tienCk) * $ts / 100;

        $ret = $this->retOf(AsSOInsCT4::call([
            'pMa_cty'       => $companyCode,
            'pStt_rec'      => trim($sttRec),
            'pStt_rec0'     => sprintf('%03d', $index + 1),
            'pStt_rec_dh'   => '',
            'pStt_rec0_dh'  => '',
            'pStt_rec_px'   => '',
            'pStt_rec0_px'  => '',
            'pStt_rec_hd'   => '',
            'pStt_rec0_hd'  => '',
            'pSo_dh'        => '',
            'pSo_px'        => '',
            'pSo_hd'        => '',
            'pMa_vt'        => $maVt,
            'pTen_vt'       => trim((string) ($row['ten_vt'] ?? '')),
            'pDvt'          => trim((string) ($row['dvt'] ?? '')),
            'pSo_luong'     => $soLuong,
            'pSo_luong_qd'  => $soLuong,
            'pGia_nt2'      => $gia,
            'pGia2'         => $gia,
            'pTien_nt2'     => $tien,
            'pTien2'        => $tien,
            'pTl_ck'        => $tlCk,
            'pTien_ck_nt'   => $tienCk,
            'pTien_ck'      => $tienCk,
            'pCk_ds'        => 0,
            'pCk_ds_nt'     => 0,
            'pTs_gtgt'      => $ts,
            'pThue_gtgt_nt' => $thue,
            'pThue_gtgt'    => $thue,
            'pTt_nt'        => $tien - $tienCk + $thue,
            'pTt'           => $tien - $tienCk + $thue,
            'pTk_pt'        => '',
            'pTk_thue'      => '',
            'ptk_tl'        => '',
            'pTk_gv'        => trim((string) ($row['tk_gv'] ?? '')),
            'pTk_vt'        => trim((string) ($row['tk_vt'] ?? '')),
            'pTk_ck'        => '',
            'pGia_nt'       => $gia,
            'pGia'          => $gia,
            'pTien_nt'      => $tien,
            'pTien'         => $tien,
            'pKhuyen_mai'   => 0,
            'pTra_ck'       => 0,
            'pMa_kho'       => trim((string) ($row['ma_kho'] ?? '')),
            'pMa_vitri'     => '',
            'pMa_lo'        => trim((string) ($row['ma_lo'] ?? '')),
            'pMa_bp'        => trim((string) ($row['ma_bp'] ?? '')),
            'pMa_hd'        => trim((string) ($row['ma_hd'] ?? '')),
            'pMa_phi'       => trim((string) ($row['ma_phi'] ?? '')),
            'pMa_spct'      => trim((string) ($row['ma_spct'] ?? '')),
            'pMa_nvkd'      => trim((string) ($row['ma_nvkd'] ?? '')),
        ]));

        if (0 !== $ret) {
            throw new \RuntimeException('Lỗi lưu chi tiết SO4 dòng '.($index + 1)." (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        return null === $first ? [] : array_keys(\is_array($first) ? $first : get_object_vars($first));
    }
}
