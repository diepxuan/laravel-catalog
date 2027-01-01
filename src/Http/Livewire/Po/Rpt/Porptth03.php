<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsPORptTH03;
use Illuminate\Contracts\View\View;

/**
 * Tổng hợp chi phí mua hàng (PORptTH03, menu 10.20.12 — alias 10.20.50…).
 *
 * Giao diện SimbaERP (ảnh `porptth03-tong-hop-chi-phi.webp` + form gốc
 * `frmPORptTH03.cs`):
 *   Mẫu báo cáo `1. Tổng hợp chi phí mua hàng`
 *   | Tiêu đề `TỔNG HỢP CHI PHÍ MUA HÀNG`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
 *   | **Chứng từ số → Đến số** | Mã nhà cung cấp | P loại NCC1/2/3
 *   | Mã hợp đồng | Nhóm hợp đồng | Hình thức TT | Mã kho | Mã lô | Mã phí
 *   | Mã SPCT | Mã vật tư | Mã nhóm vật tư | Mã ngoại tệ + radio VND/Ngoại tệ
 *   (+ form gốc: Điều khoản TT, Mã vị trí)
 *
 * 🔑 BUG ĐÃ SỬA (2026-12-26): wrapper `AsPORptTH03` gửi **13/25** tham số
 * (thiếu `pMa_kh, pMa_nhkh, pMa_plkh1..3, pMa_vitri, pMa_nhvt, pMa_lo,
 * pMa_Phi, pMa_httt, pMa_TT, pSoct1, pSoct2`), component chỉ khai báo 13
 * property **tên sai** (`pMa_ncc`, `pPl_ncc1`, `pMa_nh_vt`, `pMA_HTTT`, `pCT1`…)
 * → filter bind **17 property không tồn tại** (bug im lặng).
 *
 * SP `asPORptTH03` (25 tham số) — thứ tự khớp `LoadData()` form gốc.
 */
class Porptth03 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    public string $pMa_hd = '';

    public string $pMa_kho = '';

    public string $pMa_vitri = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pMa_Nt = '';

    public string $pMa_nhhd = '';

    public string $pMa_plvt1 = '';

    public string $pMa_plvt2 = '';

    public string $pMa_plvt3 = '';

    public string $pMa_lo = '';

    public string $pMa_Phi = '';

    public string $pMa_httt = '';

    public string $pMa_TT = '';

    public string $pMa_spct = '';

    public string $pSoct1 = '';

    public string $pSoct2 = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'TỔNG HỢP CHI PHÍ MUA HÀNG';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsPORptTH03::class;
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
            'pMa_plkh1' => trim($this->pMa_plkh1),
            'pMa_plkh2' => trim($this->pMa_plkh2),
            'pMa_plkh3' => trim($this->pMa_plkh3),
            'pMa_hd' => trim($this->pMa_hd),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_vitri' => trim($this->pMa_vitri),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pMa_NT' => trim($this->pMa_Nt),
            'pMa_nhhd' => trim($this->pMa_nhhd),
            'pMa_plvt1' => trim($this->pMa_plvt1),
            'pMa_plvt2' => trim($this->pMa_plvt2),
            'pMa_plvt3' => trim($this->pMa_plvt3),
            'pMa_lo' => trim($this->pMa_lo),
            'pMa_Phi' => trim($this->pMa_Phi),
            'pMa_httt' => trim($this->pMa_httt),
            'pMa_TT' => trim($this->pMa_TT),
            'pMa_spct' => trim($this->pMa_spct),
            'pSoct1' => trim($this->pSoct1),
            'pSoct2' => trim($this->pSoct2),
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
            $this->pMa_Nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::po.rpt.porptth03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
