<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Vch;

use Diepxuan\Simba\StoredProcedures\AsDelTAOUT;
use Diepxuan\Simba\StoredProcedures\AsGetTAOUT;
use Diepxuan\Simba\StoredProcedures\AsInsTAOUT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 588 — SO: **Vào các hoá đơn GTGT đầu ra** `SOTaOut` — màn hình Mới / Xoá
 * (menu 06.10.35).
 *
 * Ảnh SimbaERP `sotaout-vao-hoa-don-gtgt-dau-ra.webp`: lưới (Ngày ct, Số ct,
 * Số Serial, Tên KH, Địa chỉ, Mã số thuế, Tên hàng, Tổng tiền NT, Tổng thuế NT,
 * Mã nte, Tỷ giá, Tổng tiền) + nút **Mới · Sửa · Xoá · In**.
 * `SOTaOut.dll/.../frmSOTaOut.cs`: `frmSOTaOut : frmDMView` — **ẩn**
 * `cmdSearch`, `cmdChgCode`, `lblTen`, `cboFilter`, `txtValue` → **KHÔNG tìm kiếm,
 * KHÔNG Đổi mã**; `cmdAdd`, `cmdEdit`, `cmdDel`, `cmdPrint` visible.
 * `frmSOTAOutEdit` DataBinding: `ngay_ct, ngay_lct, so_ct, so_seri, ma_kh,
 * ten_kh, ma_so_thue, dia_chi, ma_vt, ten_vt, ma_nt, so_luong, gia, ty_gia,
 * ma_thue, thue_suat, t_tien_nt, t_tien, t_thue_nt, t_thue, tk_thue, tk_du,
 * ma_bp, ma_hd, ma_spct, ghi_chu, so_seri_mhd`.
 *
 * 🔑 SP (`sysDAOInfo` table `TaOut`):
 *  - đọc **`asGetTAOUT`** (4: `pMa_cty, pStt_rec, pStt_rec0, pStruct`) →
 *    **cty 001 = 84.955 dòng**, 81.032 `stt_rec` khác nhau (81.929 SO3, 26 PO5)
 *  - `asInsTAOUT` (**37**): `pMa_cty, pStt_rec, pStt_rec0, pMa_ct, pNgay_ct,
 *    pThang, pNam, pNgay_lct, pSo_ct, pSo_seri, pSo_seri_mhd, pMa_kh, pTen_kh,
 *    pDia_chi, pMa_so_thue, pMa_vt, pTen_vt, pSo_luong, pGia, pGia_nt, pMa_nt,
 *    pTy_gia, pT_tien, pT_tien_nt, pMa_thue, pThue_suat, pT_thue, pT_thue_nt,
 *    pTk_thue, pTk_du, pMa_spct, pMa_lo, pMa_bp, pMa_hd, pGhi_chu, pLUser, pRet`
 *  - `asDelTAOUT` (3: `pMa_cty, pStt_rec, pRet`) — xoá **theo `stt_rec`** (cả dòng
 *    chi tiết: SP `Delete TAOUT where Ma_cty = .. and Stt_rec = ..`)
 *  - ⚠️ **KHÔNG có SP update** (`asUpdTAOUT` không tồn tại trong DB) → Portal
 *    chỉ hỗ trợ **Mới + Xoá**; "Sửa" theo DLL sẽ sửa trực tiếp DataTable rồi
 *    gọi Insert/Delete — ghi nhận cho task sau.
 *
 * 🐛 2 wrapper bug đã fix (pRet OUTPUT): `AsInsTAOUT`, `AsDelTAOUT`.
 */
class SotaoutEdit extends Component
{
    public ?string $pStt_rec = null;

    public string $pMode = 'create';

    public string $pStt_rec0 = '001';

    public string $pMa_ct = 'SOUT';

    public string $pNgay_ct = '';

    public int $pThang = 1;

    public int $pNam = 2000;

    public string $pNgay_lct = '';

    public string $pSo_ct = '';

    public string $pSo_seri = '';

    public string $pSo_seri_mhd = '';

    public string $pMa_kh = '';

    public string $pTen_kh = '';

    public string $pDia_chi = '';

    public string $pMa_so_thue = '';

    public string $pMa_vt = '';

    public string $pTen_vt = '';

    public float $pSo_luong = 0;

    public float $pGia = 0;

    public float $pGia_nt = 0;

    public string $pMa_nt = 'VND';

    public float $pTy_gia = 1;

    public float $pT_tien = 0;

    public float $pT_tien_nt = 0;

    public string $pMa_thue = '00';

    public float $pThue_suat = 0;

    public float $pT_thue = 0;

    public float $pT_thue_nt = 0;

    public string $pTk_thue = '33311';

    public string $pTk_du = '';

    public string $pMa_spct = '';

    public string $pMa_lo = '';

    public string $pMa_bp = '';

    public string $pMa_hd = '';

    public string $pGhi_chu = '';

    public ?string $errorMessage = null;

    public ?string $successMessage = null;

    public function mount(?string $id = null): void
    {
        $this->pNgay_ct = now()->format('Y-m-d');
        $this->pNgay_lct = now()->format('Y-m-d');
        $this->pThang = (int) now()->format('n');
        $this->pNam = (int) now()->format('Y');

        if (null !== $id && '' !== $id) {
            $this->pMode = 'edit';
            $this->loadRecord($id);
        }
    }

    public function loadRecord(string $sttRec): void
    {
        try {
            $rows = AsGetTAOUT::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
                'pStt_rec0' => '',
                'pStruct' => '0',
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được hoá đơn đầu ra: '.$e->getMessage();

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
        $this->pMa_ct = (string) ($h['ma_ct'] ?? 'SOUT');
        $this->pNgay_ct = $this->dateOnly($h['ngay_ct'] ?? '');
        $this->pThang = (int) ($h['thang'] ?? 1);
        $this->pNam = (int) ($h['nam'] ?? 2000);
        $this->pNgay_lct = $this->dateOnly($h['ngay_lct'] ?? '');
        $this->pSo_ct = (string) ($h['so_ct'] ?? '');
        $this->pSo_seri = (string) ($h['so_seri'] ?? '');
        $this->pSo_seri_mhd = (string) ($h['so_seri_mhd'] ?? '');
        $this->pMa_kh = (string) ($h['ma_kh'] ?? '');
        $this->pTen_kh = (string) ($h['ten_kh'] ?? '');
        $this->pDia_chi = (string) ($h['dia_chi'] ?? '');
        $this->pMa_so_thue = (string) ($h['ma_so_thue'] ?? '');
        $this->pMa_vt = (string) ($h['ma_vt'] ?? '');
        $this->pTen_vt = (string) ($h['ten_vt'] ?? '');
        $this->pSo_luong = (float) ($h['so_luong'] ?? 0);
        $this->pGia = (float) ($h['gia'] ?? 0);
        $this->pGia_nt = (float) ($h['gia_nt'] ?? 0);
        $this->pMa_nt = (string) ($h['ma_nt'] ?? 'VND');
        $this->pTy_gia = (float) ($h['ty_gia'] ?? 1);
        $this->pT_tien = (float) ($h['t_tien'] ?? 0);
        $this->pT_tien_nt = (float) ($h['t_tien_nt'] ?? 0);
        $this->pMa_thue = (string) ($h['ma_thue'] ?? '00');
        $this->pThue_suat = (float) ($h['thue_suat'] ?? 0);
        $this->pT_thue = (float) ($h['t_thue'] ?? 0);
        $this->pT_thue_nt = (float) ($h['t_thue_nt'] ?? 0);
        $this->pTk_thue = (string) ($h['tk_thue'] ?? '');
        $this->pTk_du = (string) ($h['tk_du'] ?? '');
        $this->pMa_spct = (string) ($h['ma_spct'] ?? '');
        $this->pMa_lo = (string) ($h['ma_lo'] ?? '');
        $this->pMa_bp = (string) ($h['ma_bp'] ?? '');
        $this->pMa_hd = (string) ($h['ma_hd'] ?? '');
        $this->pGhi_chu = (string) ($h['ghi_chu'] ?? '');
    }

    public function recalcTotals(): void
    {
        $gia = $this->pGia > 0 ? $this->pGia : $this->pGia_nt * $this->pTy_gia;
        $this->pT_tien = round($this->pSo_luong * $gia, 4);
        $tyGia = $this->pTy_gia > 0 ? $this->pTy_gia : 1;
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
        ], [
            'pMa_kh.required' => 'Mã khách hàng không được rỗng.',
            'pNgay_ct.required' => 'Ngày chứng từ không được rỗng.',
        ]);

        $this->recalcTotals();
        $maCty = (string) \CatalogService::company()->id;

        try {
            $payload = [
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec ?: '',
                'pStt_rec0' => $this->pStt_rec0 ?: '001',
                'pMa_ct' => '' !== trim($this->pMa_ct) ? trim($this->pMa_ct) : 'SOUT',
                'pNgay_ct' => $this->pNgay_ct,
                'pThang' => $this->pThang,
                'pNam' => $this->pNam,
                'pNgay_lct' => '' !== $this->pNgay_lct ? $this->pNgay_lct : $this->pNgay_ct,
                'pSo_ct' => trim($this->pSo_ct),
                'pSo_seri' => trim($this->pSo_seri),
                'pSo_seri_mhd' => trim($this->pSo_seri_mhd),
                'pMa_kh' => trim($this->pMa_kh),
                'pTen_kh' => trim($this->pTen_kh),
                'pDia_chi' => trim($this->pDia_chi),
                'pMa_so_thue' => trim($this->pMa_so_thue),
                'pMa_vt' => trim($this->pMa_vt),
                'pTen_vt' => trim($this->pTen_vt),
                'pSo_luong' => $this->pSo_luong,
                'pGia' => $this->pGia,
                'pGia_nt' => $this->pGia_nt,
                'pMa_nt' => '' !== trim($this->pMa_nt) ? trim($this->pMa_nt) : 'VND',
                'pTy_gia' => $this->pTy_gia > 0 ? $this->pTy_gia : 1,
                'pT_tien' => $this->pT_tien,
                'pT_tien_nt' => $this->pT_tien_nt,
                'pMa_thue' => trim($this->pMa_thue),
                'pThue_suat' => $this->pThue_suat,
                'pT_thue' => $this->pT_thue,
                'pT_thue_nt' => $this->pT_thue_nt,
                'pTk_thue' => trim($this->pTk_thue),
                'pTk_du' => trim($this->pTk_du),
                'pMa_spct' => trim($this->pMa_spct),
                'pMa_lo' => trim($this->pMa_lo),
                'pMa_bp' => trim($this->pMa_bp),
                'pMa_hd' => trim($this->pMa_hd),
                'pGhi_chu' => trim($this->pGhi_chu),
                'pLUser' => $this->lUser(),
            ];

            $ret = $this->retOf(AsInsTAOUT::call($payload));
            if (0 !== $ret) {
                throw new \RuntimeException('Lỗi lưu hoá đơn đầu ra (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã lưu hoá đơn GTGT đầu ra.';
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
            $ret = $this->retOf(AsDelTAOUT::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $this->pStt_rec,
            ]));
            if (0 !== $ret) {
                throw new \RuntimeException('Không thể xóa hoá đơn (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã xóa hoá đơn '.$this->pStt_rec.'.';
            $this->redirect(simbaroute('so.vch.sotaout'));
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::so.vch.sotaout-edit', [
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
