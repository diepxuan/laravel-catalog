<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Diepxuan\Simba\StoredProcedures\AsDelTain;
use Diepxuan\Simba\StoredProcedures\AsGetTain;
use Diepxuan\Simba\StoredProcedures\AsInsTaIn;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 589 — PO: **Vào các hoá đơn GTGT đầu vào** `POTaIn` — màn hình Mới / Xem-Xoá
 * (menu 10.10.53).
 *
 * `POTAIN.dll/AsiaErp.UserInterface/frmPOTaIn.cs`: `frmPOTaIn : frmDMComplexView`
 * — **ẩn** `txtValue`, `cboFilter`, `lblTen`, `cmdSearch`, `cmdChgCode` → **KHÔNG
 * tìm kiếm, KHÔNG Đổi mã**; `cmdAdd`, `cmdEdit`, `cmdDel` visible.
 * `frmPOTAINEdit` DataBinding: `ngay_ct, ngay_ct0, so_ct, so_ct0, so_seri0,
 * mau_bc, ma_kh, ten_kh, ma_so_thue, dia_chi, ma_vt, ten_vt, so_luong, ...`;
 * `chkKsd.Visible = false`.
 *
 * 🔑 SP (`sysDAOInfo` table `Tain`):
 *  - đọc **`asGetTain`** (2: `pMa_cty, pStt_rec`) — **bắt buộc `stt_rec`** (để trống
 *    = 0 dòng) → component đọc `Tain` bằng DB facade cho danh sách, còn form sửa
 *    dùng SP gốc `asGetTain` theo `stt_rec` → **1 dòng** (36 cột)
 *  - `asInsTaIn` (**42**: `pMa_cty, pStt_rec, pStt_rec0, pMa_ct, pMa_bp, pNgay_ct,
 *    pSo_seri_mhd, pNgay_ct0, pSo_ct, pSo_ct0, pSo_seri0, pMau_bc, pMa_kh, pTen_kh,
 *    pDia_chi, pMa_so_thue, pMa_vt, pTen_vt, pSo_luong, pGia_nt, pTien_hang_nt,
 *    pThue_nk_nt, pThue_ttdb_nt, pT_tien_nt, pThue_suat, pT_thue_nt, pMa_nt, pTy_gia,
 *    pGia, pTien_hang, pThue_nk, pThue_ttdb, pT_tien, pT_thue, pTk_thue_no, pTk_du,
 *    pGhi_chu, pMa_spct, pMa_lo, pVAT_NK, pStt_rec_pc, pRet`)
 *  - `asDelTain` (3: `pMa_cty, pStt_rec, pRet`) — xoá theo `stt_rec`
 *  - **KHÔNG có SP update** → chỉ **Mới + Xem/Xoá**
 *  - `Tain` 42 cột; **cty 001 = 79 dòng** (PO3 79). Dòng mới nhất:
 *    `stt_rec=001wPO30000000708748, ma_ct=PO3, so_ct=HDMH00134, so_ct0=26E737,
 *    ngay_ct=2026-04-11, ma_kh=CCEVERON, ten_kh=Everon, t_tien=7.755.919,
 *    thue_suat=8, t_thue=620.474, tk_thue_no=1331, tk_du=331`.
 *
 * 🐛 2 wrapper bug đã fix (pRet OUTPUT): `AsInsTaIn`, `AsDelTain`.
 */
class PotainEdit extends Component
{
    public ?string $pStt_rec = null;

    public string $pMode = 'create';

    public string $pStt_rec0 = '001';

    public string $pMa_ct = 'PO3';

    public string $pMa_bp = '';

    public string $pNgay_ct = '';

    public string $pSo_seri_mhd = '';

    public string $pNgay_ct0 = '';

    public string $pSo_ct = '';

    public string $pSo_ct0 = '';

    public string $pSo_seri0 = '';

    public string $pMau_bc = '1';

    public string $pMa_kh = '';

    public string $pTen_kh = '';

    public string $pDia_chi = '';

    public string $pMa_so_thue = '';

    public string $pMa_vt = '';

    public string $pTen_vt = '';

    public float $pSo_luong = 0;

    public float $pGia_nt = 0;

    public float $pTien_hang_nt = 0;

    public float $pThue_nk_nt = 0;

    public float $pThue_ttdb_nt = 0;

    public float $pT_tien_nt = 0;

    public float $pThue_suat = 0;

    public float $pT_thue_nt = 0;

    public string $pMa_nt = 'VND';

    public float $pTy_gia = 1;

    public float $pGia = 0;

    public float $pTien_hang = 0;

    public float $pThue_nk = 0;

    public float $pThue_ttdb = 0;

    public float $pT_tien = 0;

    public float $pT_thue = 0;

    public string $pTk_thue_no = '1331';

    public string $pTk_du = '331';

    public string $pGhi_chu = '';

    public string $pMa_spct = '';

    public string $pMa_lo = '';

    public string $pVAT_NK = '0';

    public string $pStt_rec_pc = '';

    public ?string $errorMessage = null;

    public ?string $successMessage = null;

    public function mount(?string $id = null): void
    {
        $this->pNgay_ct = now()->format('Y-m-d');
        $this->pNgay_ct0 = now()->format('Y-m-d');

        if (null !== $id && '' !== $id) {
            $this->pMode = 'edit';
            $this->loadRecord($id);
        }
    }

    public function loadRecord(string $sttRec): void
    {
        try {
            $rows = AsGetTain::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được hoá đơn đầu vào: '.$e->getMessage();

            return;
        }

        $first = $rows->first();
        if (null === $first) {
            $this->errorMessage = 'Không tìm thấy hoá đơn '.$sttRec.'.';

            return;
        }

        $h = is_array($first) ? $first : (array) $first;
        $this->pStt_rec = (string) ($h['stt_rec'] ?? $sttRec);
        $this->pStt_rec0 = (string) ($h['stt_rec0'] ?? '001');
        $this->pMa_ct = (string) ($h['ma_ct'] ?? 'PO3');
        $this->pMa_bp = (string) ($h['ma_bp'] ?? '');
        $this->pNgay_ct = $this->dateOnly($h['ngay_ct'] ?? '');
        $this->pSo_seri_mhd = (string) ($h['so_seri_mhd'] ?? '');
        $this->pNgay_ct0 = $this->dateOnly($h['ngay_ct0'] ?? '');
        $this->pSo_ct = (string) ($h['so_ct'] ?? '');
        $this->pSo_ct0 = (string) ($h['so_ct0'] ?? '');
        $this->pSo_seri0 = (string) ($h['so_seri0'] ?? '');
        $this->pMau_bc = (string) ($h['mau_bc'] ?? '');
        $this->pMa_kh = (string) ($h['ma_kh'] ?? '');
        $this->pTen_kh = (string) ($h['ten_kh'] ?? '');
        $this->pDia_chi = (string) ($h['dia_chi'] ?? '');
        $this->pMa_so_thue = (string) ($h['ma_so_thue'] ?? '');
        $this->pMa_vt = (string) ($h['ma_vt'] ?? '');
        $this->pTen_vt = (string) ($h['ten_vt'] ?? '');
        $this->pSo_luong = (float) ($h['so_luong'] ?? 0);
        $this->pGia_nt = (float) ($h['gia_nt'] ?? 0);
        $this->pTien_hang_nt = (float) ($h['tien_hang_nt'] ?? $h['Tien_hang_nt'] ?? 0);
        $this->pThue_nk_nt = (float) ($h['thue_nk_nt'] ?? 0);
        $this->pThue_ttdb_nt = (float) ($h['thue_ttdb_nt'] ?? 0);
        $this->pT_tien_nt = (float) ($h['t_tien_nt'] ?? 0);
        $this->pThue_suat = (float) ($h['thue_suat'] ?? 0);
        $this->pT_thue_nt = (float) ($h['t_thue_nt'] ?? 0);
        $this->pMa_nt = (string) ($h['ma_nt'] ?? 'VND');
        $this->pTy_gia = (float) ($h['ty_gia'] ?? 1);
        $this->pGia = (float) ($h['gia'] ?? 0);
        $this->pTien_hang = (float) ($h['tien_hang'] ?? $h['Tien_hang'] ?? 0);
        $this->pThue_nk = (float) ($h['thue_nk'] ?? 0);
        $this->pThue_ttdb = (float) ($h['thue_ttdb'] ?? 0);
        $this->pT_tien = (float) ($h['t_tien'] ?? 0);
        $this->pT_thue = (float) ($h['t_thue'] ?? 0);
        $this->pTk_thue_no = (string) ($h['tk_thue_no'] ?? '');
        $this->pTk_du = (string) ($h['tk_du'] ?? '');
        $this->pGhi_chu = (string) ($h['ghi_chu'] ?? '');
        $this->pMa_spct = (string) ($h['ma_spct'] ?? '');
        $this->pMa_lo = (string) ($h['ma_lo'] ?? '');
        $this->pVAT_NK = (string) ($h['VAT_NK'] ?? $h['vat_nk'] ?? '0');
        $this->pStt_rec_pc = (string) ($h['stt_rec_pc'] ?? '');
    }

    public function recalcTotals(): void
    {
        $gia = $this->pGia > 0 ? $this->pGia : $this->pGia_nt * $this->pTy_gia;
        $this->pTien_hang = round($this->pSo_luong * $gia, 4);
        $tyGia = $this->pTy_gia > 0 ? $this->pTy_gia : 1;
        $this->pTien_hang_nt = round($this->pTien_hang / $tyGia, 4);
        $this->pT_tien = $this->pTien_hang + $this->pThue_nk + $this->pThue_ttdb;
        $this->pT_tien_nt = round($this->pT_tien / $tyGia, 4);
        $this->pT_thue = round($this->pT_tien * $this->pThue_suat / 100, 4);
        $this->pT_thue_nt = round($this->pT_thue / $tyGia, 4);
    }

    public function submit(): void
    {
        $this->errorMessage = null;
        $this->successMessage = null;

        $this->validate([
            'pMa_kh' => ['required', 'string', 'max:20'],
            'pNgay_ct' => ['required', 'date'],
            'pSo_ct0' => ['required', 'string', 'max:20'],
        ], [
            'pMa_kh.required' => 'Mã khách hàng không được rỗng.',
            'pNgay_ct.required' => 'Ngày chứng từ không được rỗng.',
            'pSo_ct0.required' => 'Số hoá đơn không được rỗng.',
        ]);

        $this->recalcTotals();
        $maCty = (string) \CatalogService::company()->id;

        try {
            $ret = $this->retOf(AsInsTaIn::call([
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec ?: '',
                'pStt_rec0' => $this->pStt_rec0 ?: '001',
                'pMa_ct' => '' !== trim($this->pMa_ct) ? trim($this->pMa_ct) : 'PO3',
                'pMa_bp' => trim($this->pMa_bp),
                'pNgay_ct' => $this->pNgay_ct,
                'pSo_seri_mhd' => trim($this->pSo_seri_mhd),
                'pNgay_ct0' => '' !== $this->pNgay_ct0 ? $this->pNgay_ct0 : $this->pNgay_ct,
                'pSo_ct' => trim($this->pSo_ct),
                'pSo_ct0' => trim($this->pSo_ct0),
                'pSo_seri0' => trim($this->pSo_seri0),
                'pMau_bc' => trim($this->pMau_bc),
                'pMa_kh' => trim($this->pMa_kh),
                'pTen_kh' => trim($this->pTen_kh),
                'pDia_chi' => trim($this->pDia_chi),
                'pMa_so_thue' => trim($this->pMa_so_thue),
                'pMa_vt' => trim($this->pMa_vt),
                'pTen_vt' => trim($this->pTen_vt),
                'pSo_luong' => $this->pSo_luong,
                'pGia_nt' => $this->pGia_nt,
                'pTien_hang_nt' => $this->pTien_hang_nt,
                'pThue_nk_nt' => $this->pThue_nk_nt,
                'pThue_ttdb_nt' => $this->pThue_ttdb_nt,
                'pT_tien_nt' => $this->pT_tien_nt,
                'pThue_suat' => $this->pThue_suat,
                'pT_thue_nt' => $this->pT_thue_nt,
                'pMa_nt' => '' !== trim($this->pMa_nt) ? trim($this->pMa_nt) : 'VND',
                'pTy_gia' => $this->pTy_gia > 0 ? $this->pTy_gia : 1,
                'pGia' => $this->pGia,
                'pTien_hang' => $this->pTien_hang,
                'pThue_nk' => $this->pThue_nk,
                'pThue_ttdb' => $this->pThue_ttdb,
                'pT_tien' => $this->pT_tien,
                'pT_thue' => $this->pT_thue,
                'pTk_thue_no' => trim($this->pTk_thue_no),
                'pTk_du' => trim($this->pTk_du),
                'pGhi_chu' => trim($this->pGhi_chu),
                'pMa_spct' => trim($this->pMa_spct),
                'pMa_lo' => trim($this->pMa_lo),
                'pVAT_NK' => trim($this->pVAT_NK),
                'pStt_rec_pc' => trim($this->pStt_rec_pc),
                'pLUser' => $this->lUser(),
            ]));
            if (0 !== $ret) {
                throw new \RuntimeException('Lỗi lưu hoá đơn đầu vào (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã lưu hoá đơn GTGT đầu vào.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function deleteRecord(): void
    {
        $this->errorMessage = null;
        $this->successMessage = null;

        if (null === $this->pStt_rec || '' === $this->pStt_rec) {
            $this->errorMessage = 'Chưa có chứng từ để xóa.';

            return;
        }

        try {
            $ret = $this->retOf(AsDelTain::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $this->pStt_rec,
            ]));
            if (0 !== $ret) {
                throw new \RuntimeException('Không thể xóa hoá đơn (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã xóa hoá đơn '.$this->pStt_rec.'.';
            $this->redirect(simbaroute('po.vch.potain'));
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::po.vch.potain-edit', [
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
