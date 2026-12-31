<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptTHX01;
use Illuminate\Contracts\View\View;

/**
 * Tổng hợp hàng xuất (INRptTHX01) — 23 tham số.
 */
/**
 * Tổng hợp hàng xuất (INRptTHX01, menu 14.20.23 / 18.20.23 / 20.30.17).
 *
 * Giao diện SimbaERP (ảnh `inrptthx01-tong-hop-hang-xuat-loc.webp` + form gốc
 * `frmINRptTHX01.cs`):
 *   Mẫu báo cáo `1. Tổng hợp hàng xuất kho`
 *   | Tiêu đề `TỔNG HỢP HÀNG XUẤT KHO`
 *   | Kỳ báo cáo (tháng 11 + 01/11–30/11/2026)
 *   | **Loại phiếu xuất** (`Tất cả`) | **Chứng từ số → đến số** | **Mã khách hàng**
 *   | **Mã vật tư** | **Nhóm vật tư** | **Tài khoản VT** | **Tài khoản đ/ư**
 *   | **Mã bộ phận** | **Mã hợp đồng** | **Mã dạng N/X** | **Mã kho nhập**
 *   | **Mã kho xuất** | **Mã lô** | ☑ **Tính phát sinh điều chuyển**.
 *
 * SP `asINRptTHX01` — **21 tham số** (payload có **23** → đã bỏ 2 key thừa):
 * `@pMa_cty, @pNgay1, @pNgay2, @pCtu1, @pCtu2, @pLoai_px, @pMa_kh, @pMa_Hd,
 * @pMa_nx, @pMa_kho_xuat, @pMa_kho_nhap, @pMa_lo, @pMa_vt, @pNhom_VT, @pTK_VT,
 * @pMa_bp, @pPSDC, @pMa_NT, @pTk_Du, @pNgoai_te, @pDVT`.
 *
 * 🔑 BUG ĐÃ SỬA (2026-12-26):
 *   - payload gửi **`pMa_phi`** + **`pMa_spct`** — 2 tham số **bị comment out**
 *     trong SP (`--@pMa_phi NVARCHAR(20)=''`, `--@pMa_spct NVARCHAR(20)=''`)
 *     → key thừa, đã bỏ khỏi `procedurePayload()`
 *   - `pPSDC` mặc định `''` → phải **`'1'`** (ảnh tick + `ChkPsdc.Checked = true`
 *     + SP `@pPSDC NVARCHAR(8) = '1'`) — `'1'` → **291 dòng**, `''` → 205
 *   - `pNgay1`/`pNgay2` để `null` → SP **0 dòng**
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer / Loại phiếu xuất / Nhóm vật tư /
 *     Mã dạng NX / Mã kho nhập / Mã lô / PSDC
 *
 * 🔑 `@pDVT` — SP comment: `--0 chứng từ / 1 kho / 2 mua / 3 bán`.
 * 🔑 `@pNgoai_te` — form gốc: `optVND.Checked` → `"0"`, `optNt.Checked` → `"1"`.
 * 🔑 `@pPSDC` — SP comment: `-- 0: không tính phát sinh điều chuyển; 1: có tính`.
 */
class Inrptthx01 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pCtu1 = '';

    public string $pCtu2 = '';

    public string $pLoai_px = '';

    public string $pMa_kh = '';

    public string $pMa_Hd = '';

    public string $pMa_nx = '';

    public string $pMa_kho_xuat = '';

    public string $pMa_kho_nhap = '';

    public string $pMa_lo = '';

    public string $pMa_vt = '';

    public string $pNhom_VT = '';

    public string $pTK_VT = '1561';

    public string $pMa_bp = '';

    /** PS dieu chuyen — mac dinh '1' (anh tick + form goc ChkPsdc.Checked = true + SP @pPSDC='1'). */
    public string $pPSDC = '1';

    public string $pMa_NT = 'VND';

    public string $pTk_Du = '';

    public string $pMa_phi = '';

    public string $pNgoai_te = '0';

    public string $pMa_spct = '';

    public string $pDVT = '0';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'TỔNG HỢP HÀNG XUẤT KHO';

    protected function spClass(): string
    {
        return AsINRptTHX01::class;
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
            'pCtu1' => trim($this->pCtu1),
            'pCtu2' => trim($this->pCtu2),
            'pLoai_px' => trim($this->pLoai_px),
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_Hd' => trim($this->pMa_Hd),
            'pMa_nx' => trim($this->pMa_nx),
            'pMa_kho_xuat' => trim($this->pMa_kho_xuat),
            'pMa_kho_nhap' => trim($this->pMa_kho_nhap),
            'pMa_lo' => trim($this->pMa_lo),
            'pMa_vt' => trim($this->pMa_vt),
            'pNhom_VT' => trim($this->pNhom_VT),
            'pTK_VT' => trim($this->pTK_VT),
            'pMa_bp' => trim($this->pMa_bp),
            'pPSDC' => trim($this->pPSDC),
            'pMa_NT' => trim($this->pMa_NT),
            'pTk_Du' => trim($this->pTk_Du),
            'pNgoai_te' => trim($this->pNgoai_te),
            'pDVT' => trim($this->pDVT),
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
        return view('catalog::in.rpt.inrptthx01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
