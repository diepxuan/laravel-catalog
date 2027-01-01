<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsPORptTH02;
use Illuminate\Contracts\View\View;

/**
 * Tổng hợp mua hàng theo kỳ (PORptTH02, menu 10.20.11 / 71 / 74 / 77 / 80).
 *
 * Giao diện SimbaERP (ảnh `porptth02-tong-hop-theo-ky.webp` + form gốc
 * `frmPORptTH02.cs`):
 *   Mẫu báo cáo `1. Tổng hợp hóa đơn mua hàng trong nước theo kỳ`
 *   | Tiêu đề `TỔNG HỢP HÓA ĐƠN MUA HÀNG TRONG NƯỚC THEO KỲ`
 *   | **Loại** (`Theo tháng` / Theo quý / Theo năm → `THANG`/`QUY`/`NAM`)
 *   | **Loại phiếu** (`asSIGetDmSo_ct` module PO — mặc định `PO3`)
 *   | **Từ tháng `1`** | **Năm `2026`** | **Số kỳ `1`**
 *   | **Mã ngoại tệ** (`VND`) + radio VND/Ngoại tệ.
 *
 * SP `asPORptTH02` — **8 tham số**: `@pma_cty, @pLoai, @pMa_ct, @pThang,
 * @pNam, @pSo_ky, @pMa_nt, @pIs_nt`.
 *   `@pLoai`: 'THANG' Theo tháng · 'QUY' Theo quý · 'NAM' Theo năm.
 *   `@pMa_nt NVARCHAR(3) = 'VND'`.
 *
 * 5 menu cùng DLL, khác `sysReportInfo.par0` (loại phiếu):
 *   10.20.11 mau 04 par0=**PO3** (HĐ mua hàng trong nước) · mau 05 par0=**PO7**
 *   (HĐ nhập khẩu) · mau 06 par0=**PO6** (HĐ dịch vụ) · mau 07 par0=**PO4**
 *   (phiếu nhập chi phí) · mau 08 par0=**PO5** (phiếu xuất trả lại NCC).
 *   → 5 alias `Porptth02102011/71/74/77/80` đã set `pMa_ct` tương ứng.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - 7 property để `null` → SP trả 0 dòng (bug pattern); có dữ liệu:
 *     PO3 tháng 1 → **232 dòng / 22 cột**
 *   - Thiếu Mẫu báo cáo / Tiêu đề / timer; 6 label thô
 *   - `pLoai` phải là `THANG`/`QUY`/`NAM` (form gốc `cboLoai`)
 *   - SP trả **1245 dòng** (NAM) → cần cap 300
 */
class Porptth02 extends AbstractReport
{
    /** Loại kỳ: THANG | QUY | NAM. */
    public string $pLoai = 'THANG';

    /** Loại phiếu — `asSIGetDmSo_ct` module PO; mặc định PO3 theo ảnh. */
    public string $pMa_ct = 'PO3';

    /** Từ tháng — ảnh `1`. */
    public string $pThang = '1';

    /** Năm — ảnh `2026`. */
    public string $pNam = '';

    /** Số kỳ — ảnh `1`. */
    public string $pSo_ky = '1';

    /** Mã ngoại tệ — mặc định `VND` (SP default). */
    public string $pMa_nt = 'VND';

    /** Radio Ngoại tệ — BIT. */
    public string $pIs_nt = '0';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'TỔNG HỢP HÓA ĐƠN MUA HÀNG TRONG NƯỚC THEO KỲ';

    protected function spClass(): string
    {
        return AsPORptTH02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pLoai' => trim($this->pLoai),
            'pMa_ct' => trim($this->pMa_ct),
            'pThang' => $this->pThang,
            'pNam' => $this->pNam,
            'pSo_ky' => $this->pSo_ky,
            'pMa_nt' => trim($this->pMa_nt),
            'pIs_nt' => $this->pIs_nt,
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        if ('' === $this->pNam) {
            $this->pNam = (string) now()->year;
        }
    }

    /**
     * SP tra 1245 dong (NAM) -> gioi han 300 dong cho UI.
     */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }

    public function render(): View
    {
        return view('catalog::po.rpt.porptth02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
