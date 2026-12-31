<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsPORptBK03;
use Illuminate\Contracts\View\View;

/**
 * Bảng kê chi phí mua hàng (PORptBK03, menu 08.20.12).
 *
 * Giao diện SimbaERP (ảnh `porptbk03-bang-ke-chi-phi.webp` + form gốc
 * `frmPORptBK03.cs`):
 *   Mẫu báo cáo `1. Bảng kê chi phí mua hàng` | Tiêu đề `BẢNG KÊ CHI PHÍ MUA HÀNG`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
 *   | **Chứng từ số → Đến số** | **Nhóm theo** (7 lựa chọn)
 *   | Mã nhà cung cấp | P loại NCC1/2/3 | Mã hợp đồng | Nhóm hợp đồng
 *   | **Hình thức TT** | Mã Kho | Mã lô | Mã phí | Mã SPCT | Mã vật tư
 *   | Mã nhóm vật tư | Mã ngoại tệ + radio VND/Ngoại tệ
 *   (+ form gốc: Mã bộ phận, Mã vị trí, Mã ĐKTT)
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26): filter bind `wire:model="pMa_ct"` (component
 * "Loại phiếu" `input-loai-phieu`) — property **không tồn tại**, SP `asPORptBK03`
 * cũng **không có** `@pMa_ct` (chỉ lọc theo ngày + số chứng từ). Đã xoá.
 *
 * SP `asPORptBK03` (27 tham số). `@pGroupType` = MA_KH | MA_BP | MA_HD |
 * MA_HTTT | MA_VT | STT_REC | MA_SPCT (mặc định `MA_KH`).
 * ⚠️ Điều kiện `p.cp<>0 or p.cp_nt<>0` → dữ liệu chỉ có **đến 2025-12-20**;
 * kỳ 2025-12: **6 dòng / 42 cột**.
 */
class Porptbk03 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pMa_kho = '';

    /** Mã bộ phận (form gốc). */
    public string $pMa_bp = '';

    public string $pMa_nt = 'VND';

    public string $pMa_hd = '';

    public string $pSoct1 = '';

    public string $pSoct2 = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    /** Nhóm theo: MA_KH|MA_BP|MA_HD|MA_HTTT|MA_VT|STT_REC|MA_SPCT. */
    public string $pGroupType = 'MA_KH';

    public string $pMa_nhhd = '';

    public string $pMa_plvt1 = '';

    public string $pMa_plvt2 = '';

    public string $pMa_plvt3 = '';

    public string $pMa_vitri = '';

    public string $pMa_lo = '';

    public string $pMa_httt = '';

    /** Điều khoản thanh toán (form gốc label "Điều khoản TT"). */
    public string $pMa_TT = '';

    public string $pMa_spct = '';

    public string $pMa_Phi = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG KÊ CHI PHÍ MUA HÀNG';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsPORptBK03::class;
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
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_nhkh' => trim($this->pMa_nhkh),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_bp' => trim($this->pMa_bp),
            'pMa_nt' => trim($this->pMa_nt),
            'pMa_hd' => trim($this->pMa_hd),
            'pSoct1' => trim($this->pSoct1),
            'pSoct2' => trim($this->pSoct2),
            'pMa_plkh1' => trim($this->pMa_plkh1),
            'pMa_plkh2' => trim($this->pMa_plkh2),
            'pMa_plkh3' => trim($this->pMa_plkh3),
            'pGroupType' => trim($this->pGroupType),
            'pMa_nhhd' => trim($this->pMa_nhhd),
            'pMa_plvt1' => trim($this->pMa_plvt1),
            'pMa_plvt2' => trim($this->pMa_plvt2),
            'pMa_plvt3' => trim($this->pMa_plvt3),
            'pMa_vitri' => trim($this->pMa_vitri),
            'pMa_lo' => trim($this->pMa_lo),
            'pMa_httt' => trim($this->pMa_httt),
            'pMa_TT' => trim($this->pMa_TT),
            'pMa_spct' => trim($this->pMa_spct),
            'pMa_Phi' => trim($this->pMa_Phi),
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

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_nt = 'VND';
        }
    }

    public function render(): View
    {
        return view('catalog::po.rpt.porptbk03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
