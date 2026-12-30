<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptTHN02;
use Illuminate\Contracts\View\View;

/**
 * Tổng hợp hàng nhập theo hai chỉ tiêu (INRptTHN02, menu 14.20.18 / 16.20.11 / 18.20.18).
 *
 * Giao diện SimbaERP (ảnh `inrptthn02-tong-hop-hang-nhap-hai-chi-tieu-loc.webp`
 * + form gốc `frmINRptTHN02.cs`):
 *   Mẫu báo cáo `1. Tổng hợp hàng nhập kho theo hai chỉ tiêu`
 *   | Tiêu đề `TỔNG HỢP HÀNG NHẬP KHO THEO HAI CHỈ TIÊU`
 *   | Kỳ báo cáo (tháng 11 + 01/11–30/11/2026)
 *   | **Nhóm theo** (5 lựa chọn) | **Chi tiết theo** (5 lựa chọn)
 *   | **Loại phiếu nhập** (`Tất cả`) | **Loại giao dịch** (`Tất cả`)
 *   | Chứng từ số → đến số | Mã kho | Mã vật tư | Mã nhóm vật tư | TK vật tư
 *   | TK đối ứng | Mã nhà cung cấp | Mã hợp đồng | Mã bộ phận | Mã SPCT
 *   | Mã phí | Mã lô | **Theo ĐVT** (4 lựa chọn) | **Tính các PS điều chuyển kho**.
 *
 * 🔑 `@pGroup NVARCHAR(20)` — `CASE @pGroup WHEN ...`:
 *   `MA_KH` (Nhà cung cấp) · `MA_HD` (Hợp đồng) · `MA_SPCT` (Sản phẩm công trình)
 *   · `MA_NX` (Dạng nhập xuất) · `MA_VT` (Mặt hàng).
 * 🔑 `@pDetail NVARCHAR(20)` — 5 lựa chọn: `MA_VT` (Mặt hàng) · `MA_KH` (Nhà cung
 *   cấp) · `MA_HD` (Hợp đồng) · `MA_NX` (Dạng nhập xuất) · `MA_SPCT` (SPCT).
 * 🔑 `@pDVT` — 4 lựa chọn: `0` Chứng từ · `1` Kho · `2` Mua · `3` Bán.
 * 🔑 `@pLoai_gd` — `'0'` Tất cả (mặc định SP) — LOẠI GIAO DỊCH.
 * 🔑 `@pLoai_pn` — loại phiếu nhập (`''` Tất cả, `asSIGetDmSo_ct` module IN).
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - 28 property `?string = null` → SP trả **1 dòng rỗng**; `''` → **45 dòng**;
 *     form defaults (`pGroup=MA_KH`, `pDetail=MA_VT`, `pLoai_gd='0'`,
 *     `pDVT='0'`) → **104 dòng / 10 cột**
 *   - thiếu Mẫu báo cáo / Tiêu đề
 *   - filter chỉ có 11 ô (thiếu Nhóm theo / Chi tiết theo / Loại phiếu nhập /
 *     Loại giao dịch / Theo ĐVT / PS điều chuyển); 11 label thô
 *
 * SP `asINRptTHN02` — **29 tham số** (khớp payload): `@pMa_cty, @pNgay1, @pNgay2,
 * @pCtu1, @pCtu2, @pGroup, @pDetail, @pMa_kh, @pMa_NhKH, @pMa_PLKH1/2/3,
 * @pLoai_pn, @pLoai_gd, @pMa_Hd, @pMa_vt, @pMa_kho, @pMa_vitri, @pMa_bp,
 * @pMa_spct, @pTK_VT, @pTk_Du, @pNhom_VT, @pPSDC, @pMa_nx, @pMa_lo, @pMa_phi,
 * @pMa_NT, @pDVT`.
 */
class Inrptthn02 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pCtu1 = '';

    public string $pCtu2 = '';

    /** Nhóm theo: MA_KH | MA_HD | MA_SPCT | MA_NX | MA_VT. */
    public string $pGroup = 'MA_KH';

    /** Chi tiết theo: MA_KH | MA_HD | MA_SPCT | MA_NX | MA_VT. */
    public string $pDetail = 'MA_VT';

    public string $pMa_kh = '';

    public string $pMa_NhKH = '';

    public string $pMa_PLKH1 = '';

    public string $pMa_PLKH2 = '';

    public string $pMa_PLKH3 = '';

    public string $pLoai_pn = '';

    /** Loại giao dịch: '0' Tất cả. */
    public string $pLoai_gd = '0';

    public string $pMa_Hd = '';

    public string $pMa_vt = '';

    public string $pMa_kho = '';

    public string $pMa_vitri = '';

    public string $pMa_bp = '';

    public string $pMa_spct = '';

    public string $pTK_VT = '';

    public string $pTk_Du = '';

    public string $pNhom_VT = '';

    public string $pPSDC = '';

    public string $pMa_nx = '';

    public string $pMa_lo = '';

    public string $pMa_phi = '';

    public string $pMa_NT = '';

    /** Theo ĐVT: '0' Chứng từ | '1' Kho | '2' Mua | '3' Bán. */
    public string $pDVT = '0';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'TỔNG HỢP HÀNG NHẬP KHO THEO HAI CHỈ TIÊU';

    protected function spClass(): string
    {
        return AsINRptTHN02::class;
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
            'pGroup' => (string) $this->pGroup ?? '',
            'pDetail' => (string) $this->pDetail ?? '',
            'pMa_kh' => $this->pMa_kh,
            'pMa_NhKH' => $this->pMa_NhKH,
            'pMa_PLKH1' => $this->pMa_PLKH1,
            'pMa_PLKH2' => $this->pMa_PLKH2,
            'pMa_PLKH3' => $this->pMa_PLKH3,
            'pLoai_pn' => $this->pLoai_pn,
            'pLoai_gd' => $this->pLoai_gd,
            'pMa_Hd' => $this->pMa_Hd,
            'pMa_vt' => $this->pMa_vt,
            'pMa_kho' => $this->pMa_kho,
            'pMa_vitri' => $this->pMa_vitri,
            'pMa_bp' => $this->pMa_bp,
            'pMa_spct' => $this->pMa_spct,
            'pTK_VT' => $this->pTK_VT,
            'pTk_Du' => $this->pTk_Du,
            'pNhom_VT' => $this->pNhom_VT,
            'pPSDC' => $this->pPSDC,
            'pMa_nx' => $this->pMa_nx,
            'pMa_lo' => $this->pMa_lo,
            'pMa_phi' => $this->pMa_phi,
            'pMa_NT' => $this->pMa_NT,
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
        return view('catalog::in.rpt.inrptthn02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
