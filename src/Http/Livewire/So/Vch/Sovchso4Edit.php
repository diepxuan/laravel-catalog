<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Vch;

use Diepxuan\Simba\StoredProcedures\AsGetSoCt;
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsSOGetCT4;
use Diepxuan\Simba\StoredProcedures\AsSOGetPH4;
use Diepxuan\Simba\StoredProcedures\AsSOInsCT4;
use Diepxuan\Simba\StoredProcedures\AsSOInsPH4;
use Diepxuan\Simba\StoredProcedures\AsSODelCT4;
use Diepxuan\Simba\StoredProcedures\AsSODelPH4;
use Diepxuan\Simba\StoredProcedures\AsSOUpdPH4;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 587 — SO: **Phiếu nhập hàng bán bị trả lại** `SO4` — Mới / Sửa / Xoá
 * (menu 06.10.11).
 *
 * Ảnh SimbaERP `so4-phieu-nhap-hang-ban-tra-lai.webp`: header (Mã khách hàng,
 * Địa chỉ, Người giao dịch, Mã số thuế, Diễn giải, Mã thanh toán, Ngày ctừ,
 * Số ctừ, Ngày hoá đơn, Số hoá đơn, Ngày lập, Tỷ giá, Ký hiệu mẫu, Số seri,
 * Giới hạn nợ, Dư hiện thời), tab Chi tiết / Hạch toán / Thuế gtgt; lưới chi tiết
 * (Mã hàng, Tên hàng, Đvt, Kho, Tồn, Số lượng, Giá VND, Tiền bán VND, %CK,
 * C.Khấu VND, %VAT, VAT VND, Giá vốn VND, Tiền vốn VND, NVKD); checkbox
 * "Nhập theo giá trung bình"; tổng Số lượng / Tiền nhập / Tiền hàng / Giảm giá CK /
 * Thuế GTGT / Thanh toán; nút **Mới · In · Sửa · Xoá** (F4 thêm dòng, F8 xoá dòng).
 *
 * 🔑 SP (`sysDAOInfo` table `SOPH4` / `SOCT4`):
 *  - `asSOGetPH4` (4), `asSoFilt4` (2), `asSOGetCT4` (3)
 *  - `asSOInsPH4` (**57**), `asSOUpdPH4` (**55**), `asSODelPH4` (4)
 *  - `asSOInsCT4` (**52**), `asSODelCT4` (3)
 *  - `asGetSttRec` / `asGetSoCt` — sinh số chứng từ
 *
 * 🐛 5 wrapper bug đã fix (pRet OUTPUT): `AsSOInsPH4`, `AsSOUpdPH4`, `AsSODelPH4`,
 *    `AsSOInsCT4`, `AsSODelCT4`.
 */
class Sovchso4Edit extends Component
{
    public const MA_CT = 'SO4';

    public ?string $pStt_rec = null;

    public string $pMode = 'create';

    public string $pNgay_ct = '';

    public string $pNgay_lct = '';

    public string $pNgay_hd = '';

    public string $pSo_ct = '';

    public string $pSo_hd = '';

    public string $pSo_seri_mhd = '';

    public string $pSo_seri = '';

    public string $pMa_kh = '';

    public string $pTen_kh_vat = '';

    public string $pDia_chi_vat = '';

    public string $pMa_so_thue = '';

    public string $pNguoi_gd = '';

    public string $pDien_giai = '';

    public string $pMa_httt = '131';

    public string $pTk_pt = '';

    public string $pTk_thue = '';

    public string $pMa_nt = 'VND';

    public float $pTy_gia = 1;

    public float $pT_tien = 0;

    public float $pT_ck = 0;

    public float $pT_thue = 0;

    public float $pT_tt = 0;

    public float $pT_so_luong = 0;

    public bool $pGia_tb = false;

    /** @var array<int,array<string,mixed>> */
    public array $pChiTiet = [];

    public ?string $errorMessage = null;

    public ?string $successMessage = null;

    public function mount(?string $id = null): void
    {
        $this->pNgay_ct = now()->format('Y-m-d');
        $this->pNgay_lct = now()->format('Y-m-d');
        $this->pNgay_hd = now()->format('Y-m-d');

        if (null !== $id && '' !== $id) {
            $this->pMode = 'edit';
            $this->loadVoucher($id);

            return;
        }

        try {
            // AsGetSoCt::call trả về STRING (số chứng từ), không phải Collection.
            $this->pSo_ct = (string) AsGetSoCt::call([
                'pMa_ct' => self::MA_CT,
                'pMa_Cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pNgay_Ct' => $this->pNgay_ct,
            ]);
            if ('' === $this->pSo_ct) {
                $this->pSo_ct = '00000';
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function loadVoucher(string $sttRec): void
    {
        try {
            $rows = AsSOGetPH4::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
                'pMa_ct' => self::MA_CT,
                'pStruct' => '0',
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được phiếu nhập hàng bán trả lại: '.$e->getMessage();

            return;
        }

        $first = $rows->first();
        if (null === $first) {
            $this->errorMessage = 'Không tìm thấy phiếu '.$sttRec.'.';

            return;
        }

        $h = is_array($first) ? $first : (array) $first;
        $this->pStt_rec = (string) ($h['stt_rec'] ?? $sttRec);
        $this->pSo_ct = (string) ($h['so_ct'] ?? '');
        $this->pSo_hd = (string) ($h['so_hd'] ?? '');
        $this->pSo_seri = (string) ($h['so_seri'] ?? '');
        $this->pSo_seri_mhd = (string) ($h['so_seri_mhd'] ?? '');
        $this->pNgay_ct = $this->dateOnly($h['ngay_ct'] ?? '');
        $this->pNgay_lct = $this->dateOnly($h['ngay_lct'] ?? '');
        $this->pNgay_hd = $this->dateOnly($h['ngay_hd'] ?? '');
        $this->pMa_kh = (string) ($h['ma_kh'] ?? '');
        $this->pTen_kh_vat = (string) ($h['ten_kh_vat'] ?? '');
        $this->pDia_chi_vat = (string) ($h['dia_chi_vat'] ?? '');
        $this->pMa_so_thue = (string) ($h['ma_so_thue'] ?? '');
        $this->pNguoi_gd = (string) ($h['nguoi_gd'] ?? '');
        $this->pDien_giai = (string) ($h['dien_giai'] ?? '');
        $this->pMa_httt = (string) ($h['ma_httt'] ?? '');
        $this->pTk_pt = (string) ($h['tk_pt'] ?? '');
        $this->pTk_thue = (string) ($h['tk_thue'] ?? '');
        $this->pMa_nt = (string) ($h['ma_nt'] ?? 'VND');
        $this->pTy_gia = (float) ($h['ty_gia'] ?? 1);
        $this->pT_tien = (float) ($h['t_tien'] ?? 0);
        $this->pT_ck = (float) ($h['t_ck'] ?? 0);
        $this->pT_thue = (float) ($h['t_thue'] ?? 0);
        $this->pT_tt = (float) ($h['t_tt'] ?? 0);
        $this->pT_so_luong = (float) ($h['t_so_luong'] ?? 0);
        $this->pGia_tb = (bool) ($h['gia_tb'] ?? false);

        try {
            $ct = AsSOGetCT4::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
                'pStruct' => '0',
            ]);
            $this->pChiTiet = collect($ct)->map(static function ($r) {
                $a = is_array($r) ? $r : (array) $r;

                return [
                    'stt_rec0' => (string) ($a['stt_rec0'] ?? ''),
                    'ma_vt' => (string) ($a['ma_vt'] ?? ''),
                    'ten_vt' => (string) ($a['ten_vt'] ?? ''),
                    'dvt' => (string) ($a['dvt'] ?? ''),
                    'ma_kho' => (string) ($a['ma_kho'] ?? ''),
                    'so_luong' => (float) ($a['so_luong'] ?? 0),
                    'gia' => (float) ($a['gia'] ?? 0),
                    'tien' => (float) ($a['tien'] ?? 0),
                    'tl_ck' => (float) ($a['tl_ck'] ?? 0),
                    'tien_ck' => (float) ($a['tien_ck'] ?? 0),
                    'ts_gtgt' => (float) ($a['ts_gtgt'] ?? 0),
                    'thue_gtgt' => (float) ($a['thue_gtgt'] ?? 0),
                    'tk_gv' => (string) ($a['tk_gv'] ?? ''),
                    'tk_vt' => (string) ($a['tk_vt'] ?? ''),
                    'ma_lo' => (string) ($a['ma_lo'] ?? ''),
                    'ma_bp' => (string) ($a['ma_bp'] ?? ''),
                    'ma_nvkd' => (string) ($a['ma_nvkd'] ?? ''),
                    'ma_spct' => (string) ($a['ma_spct'] ?? ''),
                    'ma_phi' => (string) ($a['ma_phi'] ?? ''),
                    'ma_hd' => (string) ($a['ma_hd'] ?? ''),
                ];
            })->all();
        } catch (\Throwable $e) {
            report($e);
            $this->pChiTiet = [];
        }
    }

    public function addRow(): void
    {
        $this->pChiTiet[] = [
            'stt_rec0' => '', 'ma_vt' => '', 'ten_vt' => '', 'dvt' => '',
            'ma_kho' => '', 'so_luong' => 0, 'gia' => 0, 'tien' => 0,
            'tl_ck' => 0, 'tien_ck' => 0, 'ts_gtgt' => 0, 'thue_gtgt' => 0,
            'tk_gv' => '', 'tk_vt' => '', 'ma_lo' => '', 'ma_bp' => '',
            'ma_nvkd' => '', 'ma_spct' => '', 'ma_phi' => '', 'ma_hd' => '',
        ];
    }

    public function removeRow(int $index): void
    {
        unset($this->pChiTiet[$index]);
        $this->pChiTiet = array_values($this->pChiTiet);
    }

    public function recalcTotals(): void
    {
        $sl = 0.0;
        $tien = 0.0;
        $ck = 0.0;
        $thue = 0.0;

        foreach ($this->pChiTiet as $i => $row) {
            $soLuong = (float) ($row['so_luong'] ?? 0);
            $gia = (float) ($row['gia'] ?? 0);
            $lineTien = $soLuong * $gia;
            $tlCk = (float) ($row['tl_ck'] ?? 0);
            $lineCk = $lineTien * $tlCk / 100;
            $ts = (float) ($row['ts_gtgt'] ?? 0);
            $lineThue = ($lineTien - $lineCk) * $ts / 100;

            $this->pChiTiet[$i]['tien'] = $lineTien;
            $this->pChiTiet[$i]['tien_ck'] = $lineCk;
            $this->pChiTiet[$i]['thue_gtgt'] = $lineThue;

            $sl += $soLuong;
            $tien += $lineTien;
            $ck += $lineCk;
            $thue += $lineThue;
        }

        $this->pT_so_luong = $sl;
        $this->pT_tien = $tien;
        $this->pT_ck = $ck;
        $this->pT_thue = $thue;
        $this->pT_tt = $tien - $ck + $thue;
    }

    public function submit(): void
    {
        $this->errorMessage = null;
        $this->successMessage = null;

        $this->validate([
            'pMa_kh' => ['required', 'string', 'max:20'],
            'pNgay_ct' => ['required', 'date'],
        ], [
            'pMa_kh.required' => 'Mã khách hàng không được rỗng.',
            'pNgay_ct.required' => 'Ngày chứng từ không được rỗng.',
        ]);

        $maCty = (string) \CatalogService::company()->id;
        $this->recalcTotals();

        try {
            if (null === $this->pStt_rec || '' === $this->pStt_rec) {
                $stt = AsGetSttRec::call([
                    'pMa_cty' => $maCty,
                    'pMa_ct' => self::MA_CT,
                ]);
                $first = $stt->first();
                $this->pStt_rec = (string) (is_array($first) ? ($first['pStt_rec'] ?? '') : ($first->pStt_rec ?? ''));
                if ('' === $this->pStt_rec) {
                    throw new \RuntimeException('Không sinh được stt_rec cho SO4.');
                }
            }

            DB::beginTransaction();

            $payload = [
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec,
                'pMa_ct' => self::MA_CT,
                'pMa_gd' => 'SO',
                'pSo_seri_mhd' => trim($this->pSo_seri_mhd),
                'pSo_seri' => trim($this->pSo_seri),
                'pSo_hd' => trim($this->pSo_hd),
                'pSo_ct' => trim($this->pSo_ct),
                'pNgay_ct' => $this->pNgay_ct,
                'pNgay_lct' => '' !== $this->pNgay_lct ? $this->pNgay_lct : $this->pNgay_ct,
                'pNgay_hd' => '' !== $this->pNgay_hd ? $this->pNgay_hd : null,
                'pMa_kh' => trim($this->pMa_kh),
                'pTen_kh_vat' => trim($this->pTen_kh_vat),
                'pDia_chi_vat' => trim($this->pDia_chi_vat),
                'pMa_so_thue' => trim($this->pMa_so_thue),
                'pNguoi_gd' => trim($this->pNguoi_gd),
                'pDien_giai' => trim($this->pDien_giai),
                'pMa_nt' => '' !== trim($this->pMa_nt) ? trim($this->pMa_nt) : 'VND',
                'pTy_gia' => $this->pTy_gia > 0 ? $this->pTy_gia : 1,
                'pMa_httt' => trim($this->pMa_httt),
                'pTk_pt' => trim($this->pTk_pt),
                'pTk_thue' => trim($this->pTk_thue),
                'pTk_ck_ds' => '',
                'pHan_ck' => 0,
                'pTl_ck' => 0,
                'pHan_tt' => 0,
                'pLs_qh' => 0,
                'pGia_tb' => $this->pGia_tb,
                'pSua_tien' => false,
                'pSua_ck' => false,
                'pSua_thue' => false,
                'pSo_pn' => '',
                'pNgay_pn' => null,
                'pDia_chi_pn' => '',
                'pNguoi_gd_pn' => '',
                'pTel_pn' => '',
                'pDien_giai_pn' => '',
                'pT_tien2' => 0,
                'pT_tien_nt2' => 0,
                'pT_thue' => $this->pT_thue,
                'pT_thue_nt' => $this->pT_thue,
                'pkht_tain' => false,
                'pT_ck' => $this->pT_ck,
                'pT_ck_nt' => $this->pT_ck,
                'pT_ck_ds' => 0,
                'pT_ck_ds_nt' => 0,
                'pT_tt' => $this->pT_tt,
                'pT_tt_nt' => $this->pT_tt,
                'pT_so_luong' => $this->pT_so_luong,
                'pT_tien' => $this->pT_tien,
                'pT_tien_nt' => $this->pT_tien,
                'pTao_tu_hd' => false,
                'pTrang_thai' => '0',
                'pPost2gl' => false,
                'pPost2in' => false,
                'pLUser' => $this->lUser(),
            ];

            $class = 'edit' === $this->pMode ? AsSOUpdPH4::class : AsSOInsPH4::class;
            $ret = $this->retOf($class::call($payload));
            if (0 !== $ret) {
                throw new \RuntimeException('Lỗi lưu header SO4 (pRet='.$ret.').');
            }

            AsSODelCT4::call([
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec,
            ]);

            foreach (array_values($this->pChiTiet) as $i => $row) {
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
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $this->pStt_rec,
                    'pStt_rec0' => sprintf('%03d', $i + 1),
                    'pStt_rec_dh' => '',
                    'pStt_rec0_dh' => '',
                    'pStt_rec_px' => '',
                    'pStt_rec0_px' => '',
                    'pStt_rec_hd' => '',
                    'pStt_rec0_hd' => '',
                    'pSo_dh' => '',
                    'pSo_px' => '',
                    'pSo_hd' => '',
                    'pMa_vt' => $maVt,
                    'pTen_vt' => trim((string) ($row['ten_vt'] ?? '')),
                    'pDvt' => trim((string) ($row['dvt'] ?? '')),
                    'pSo_luong' => $soLuong,
                    'pSo_luong_qd' => $soLuong,
                    'pGia_nt2' => $gia,
                    'pGia2' => $gia,
                    'pTien_nt2' => $tien,
                    'pTien2' => $tien,
                    'pTl_ck' => $tlCk,
                    'pTien_ck_nt' => $tienCk,
                    'pTien_ck' => $tienCk,
                    'pCk_ds' => 0,
                    'pCk_ds_nt' => 0,
                    'pTs_gtgt' => $ts,
                    'pThue_gtgt_nt' => $thue,
                    'pThue_gtgt' => $thue,
                    'pTt_nt' => $tien - $tienCk + $thue,
                    'pTt' => $tien - $tienCk + $thue,
                    'pTk_pt' => '',
                    'pTk_thue' => '',
                    'ptk_tl' => '',
                    'pTk_gv' => trim((string) ($row['tk_gv'] ?? '')),
                    'pTk_vt' => trim((string) ($row['tk_vt'] ?? '')),
                    'pTk_ck' => '',
                    'pGia_nt' => $gia,
                    'pGia' => $gia,
                    'pTien_nt' => $tien,
                    'pTien' => $tien,
                    'pKhuyen_mai' => 0,
                    'pTra_ck' => 0,
                    'pMa_kho' => trim((string) ($row['ma_kho'] ?? '')),
                    'pMa_vitri' => '',
                    'pMa_lo' => trim((string) ($row['ma_lo'] ?? '')),
                    'pMa_bp' => trim((string) ($row['ma_bp'] ?? '')),
                    'pMa_hd' => trim((string) ($row['ma_hd'] ?? '')),
                    'pMa_phi' => trim((string) ($row['ma_phi'] ?? '')),
                    'pMa_spct' => trim((string) ($row['ma_spct'] ?? '')),
                    'pMa_nvkd' => trim((string) ($row['ma_nvkd'] ?? '')),
                ]));
                if (0 !== $ctRet) {
                    throw new \RuntimeException('Lỗi lưu chi tiết SO4 dòng '.($i + 1).' (pRet='.$ctRet.').');
                }
            }

            DB::commit();

            $this->successMessage = 'Đã lưu phiếu nhập hàng bán trả lại '.$this->pStt_rec.'.';
            $this->pMode = 'edit';
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->errorMessage = $e->getMessage();
        }
    }

    public function deleteVoucher(): void
    {
        $this->errorMessage = null;
        $this->successMessage = null;

        if (null === $this->pStt_rec || '' === $this->pStt_rec) {
            $this->errorMessage = 'Chưa có chứng từ để xóa.';

            return;
        }

        try {
            $ret = $this->retOf(AsSODelPH4::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $this->pStt_rec,
                'pLUser' => $this->lUser(),
            ]));
            if (0 !== $ret) {
                throw new \RuntimeException('Không thể xóa phiếu SO4 (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã xóa phiếu '.$this->pStt_rec.'.';
            $this->redirect(simbaroute('so.vch.sovchso4'));
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::so.vch.sovchso4-edit', [
            'mode' => $this->pMode,
        ])->layout('catalog::layouts.app');
    }

    private function retOf(mixed $res): int
    {
        $first = $res->first() ?? null;
        if (null === $first) {
            return 0;
        }
        $a = is_array($first) ? $first : (array) $first;

        return (int) ($a['pRet'] ?? 0);
    }

    private function dateOnly(mixed $value): string
    {
        if (null === $value || '' === (string) $value) {
            return '';
        }

        try {
            return \Illuminate\Support\Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable) {
            return substr((string) $value, 0, 10);
        }
    }

    private function lUser(): string
    {
        try {
            return (string) (\CatalogService::simbaUser()->username ?? auth()->user()->name ?? 'SYSTEM');
        } catch (\Throwable) {
            return 'SYSTEM';
        }
    }
}
