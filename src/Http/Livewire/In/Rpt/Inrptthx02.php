<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptTHX02;
use Illuminate\Contracts\View\View;

/**
 * Tổng hợp hàng xuất theo hai chỉ tiêu (INRptTHX02, menu 14.20.20 / 18.20.20).
 *
 * Giao diện SimbaERP (ảnh `inrptthx02-tong-hop-hang-xuat-hai-chi-tieu-loc.webp`
 * + form gốc `frmINRptTHX02.cs`):
 *   Mẫu báo cáo `1. Tổng hợp hàng xuất kho theo hai chỉ tiêu`
 *   | Tiêu đề `TỔNG HỢP HÀNG XUẤT KHO THEO HAI CHỈ TIÊU`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **Nhóm theo** (5) | **Chi tiết theo** (5)
 *   | **Loại phiếu xuất** (7) | **Loại giao dịch** (Tất cả)
 *   | Chứng từ số → đến số | **Mã kho nhập** | **Mã kho xuất** | Mã vật tư
 *   | Nhóm vật tư | TK vật tư | TK đối ứng | Mã khách hàng | Mã bộ phận
 *   | Mã hợp đồng | Mã SPCT | Mã phí | Mã lô | **Theo ĐVT** (4)
 *   | ☑ **Tính phát sinh điều chuyển** | Mã ngoại tệ + radio VND/Ngoại tệ.
 *
 * 🔑 `@pGroup`/`@pDetail` 5 lựa chọn (SP `CASE ... WHEN`):
 *   `MA_KH` Khách hàng · `MA_HD` Hợp đồng · `MA_SPCT` SPCT · `MA_NX` Dạng NX ·
 *   `MA_VT` Mặt hàng. Default **`MA_KH`** (SP default + ảnh `Khách hàng`).
 * 🔑 `@pLoai_px NVARCHAR(8)` — form gốc `cboLoai_px` **7 lựa chọn**:
 *   `IN2` Phiếu xuất kho · `IN3` Phiếu xuất chuyển kho · `IN5` Phiếu xuất CCDC
 *   · `IN6` Phiếu xuất trả lại NCC · `IN7` Xuất hàng · `IN8` Hóa đơn · `''` Tất cả.
 * 🔑 `@pLoai_gd NVARCHAR(1)` — `'0'` Tất cả (SP default).
 * 🔑 `@pDVT` — 4 lựa chọn: `0` Chứng từ · `1` Kho · `2` Mua · `3` Bán (ảnh `Chứng từ`).
 * 🔑 `@pPSDC` — checkbox **Tính phát sinh điều chuyển** (ảnh: tick).
 * 🔑 `@pNgoai_te` — radio VND (`'0'`) / Ngoại tệ (`'1'`), form gốc gửi `"0"`/`"1"`.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - 27 property `?string = null` → SP trả **1 dòng rỗng**; `''` + defaults →
 *     **185 dòng / 11 cột**
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer
 *   - filter chỉ 11 ô (thiếu Nhóm theo / Chi tiết theo / Loại phiếu xuất /
 *     Loại giao dịch / Mã kho nhập / Nhóm vật tư / TK đối ứng / Mã bộ phận /
 *     Mã SPCT / Mã phí / Mã lô / Theo ĐVT / PS điều chuyển / Ngoại tệ)
 *
 * SP `asINRptTHX02` — **28 tham số** (khớp payload): `@pMa_cty, @pNgay1, @pNgay2,
 * @pCtu1, @pCtu2, @pLoai_px, @pLoai_gd, @pGroup, @pDetail, @pMa_kh, @pMa_nhkh,
 * @pMa_Hd, @pMa_dangnx, @pMa_kho, @pMa_khon, @pMa_vitri, @pMa_vt, @pNhom_VT,
 * @pTK_VT, @pMa_bp, @pPSDC, @pMa_NT, @pTk_Du, @pMa_lo, @pMa_phi, @pNgoai_te,
 * @pMa_spct, @pDVT`.
 */
class Inrptthx02 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pCtu1 = '';

    public string $pCtu2 = '';

    public string $pLoai_px = '';

    /** Loại giao dịch: '0' Tất cả. */
    public string $pLoai_gd = '0';

    /** Nhóm theo: MA_KH | MA_HD | MA_SPCT | MA_NX | MA_VT. */
    public string $pGroup = 'MA_KH';

    /** Chi tiết theo: MA_KH | MA_HD | MA_SPCT | MA_NX | MA_VT. */
    public string $pDetail = 'MA_KH';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_Hd = '';

    public string $pMa_dangnx = '';

    public string $pMa_kho = '';

    public string $pMa_khon = '';

    public string $pMa_vitri = '';

    public string $pMa_vt = '';

    public string $pNhom_VT = '';

    public string $pTK_VT = '';

    public string $pMa_bp = '';

    /** Tính phát sinh điều chuyển — checkbox (ảnh: tick sẵn). */
    public string $pPSDC = '1';

    public string $pMa_NT = '';

    public string $pTk_Du = '';

    public string $pMa_lo = '';

    public string $pMa_phi = '';

    /** Ngoại tệ: '0' VND | '1' Ngoại tệ. */
    public string $pNgoai_te = '0';

    public string $pMa_spct = '';

    /** Theo ĐVT: '0' Chứng từ | '1' Kho | '2' Mua | '3' Bán. */
    public string $pDVT = '0';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'TỔNG HỢP HÀNG XUẤT KHO THEO HAI CHỈ TIÊU';

    protected function spClass(): string
    {
        return AsINRptTHX02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pCtu1' => $this->pCtu1,
            'pCtu2' => $this->pCtu2,
            'pLoai_px' => $this->pLoai_px,
            'pLoai_gd' => $this->pLoai_gd,
            'pGroup' => $this->pGroup,
            'pDetail' => $this->pDetail,
            'pMa_kh' => $this->pMa_kh,
            'pMa_nhkh' => $this->pMa_nhkh,
            'pMa_Hd' => $this->pMa_Hd,
            'pMa_dangnx' => $this->pMa_dangnx,
            'pMa_kho' => $this->pMa_kho,
            'pMa_khon' => $this->pMa_khon,
            'pMa_vitri' => $this->pMa_vitri,
            'pMa_vt' => $this->pMa_vt,
            'pNhom_VT' => $this->pNhom_VT,
            'pTK_VT' => $this->pTK_VT,
            'pMa_bp' => $this->pMa_bp,
            'pPSDC' => $this->pPSDC,
            'pMa_NT' => $this->pMa_NT,
            'pTk_Du' => $this->pTk_Du,
            'pMa_lo' => $this->pMa_lo,
            'pMa_phi' => $this->pMa_phi,
            'pNgoai_te' => $this->pNgoai_te,
            'pMa_spct' => $this->pMa_spct,
            'pDVT' => $this->pDVT,
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $this->syncTimer();
    }

    /**
     * Dong bo ky bao cao tu bo chon ky (component.timer).
     */
    private function syncTimer(): void
    {
        $timer = \CatalogService::timer();

        $this->pNgay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::in.rpt.inrptthx02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
