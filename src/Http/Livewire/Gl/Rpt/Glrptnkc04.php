<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC04;
use Illuminate\Contracts\View\View;

/**
 * Sổ nhật ký bán hàng (GLRptNKC04, menu 02.25.14).
 *
 * Giao diện SimbaERP (ảnh `glrptnkc04-so-nhat-ky-ban-hang-loc.webp`):
 *   Mẫu báo cáo `1. Sổ nhật ký bán hàng` | Tiêu đề `SỔ NHẬT KÝ BÁN HÀNG`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **TKDT hàng hoá `5111`** | **TKDT thành phẩm `5112`**
 *   | **TKDT dịch vụ `5113`** | **TK phải thu `131,111,112`**
 *   | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * 🔑 Mapping xác nhận (`OBJECT_DEFINITION asGLRptNKC04`):
 *   `@pDs_Tk_Pt`     -> `g.tk`    (TK phải thu — 131,111,112)
 *   `@pDs_Tk_Dt_Hh`  -> `g.tk_du` (TKDT hàng hoá — 5111)
 *   `@pDs_Tk_Dt_Tp`  -> `g.tk_du` (TKDT thành phẩm — 5112)
 *   `@pDs_Tk_Dt_Dv`  -> `g.tk_du` (TKDT dịch vụ — 5113)
 *
 * Kỳ 2026-12 cty 001 với default ảnh: **137 dòng / 27 cột** (0,8s).
 * Trước đây component để `null` hết → SP trả 0 dòng.
 */
class Glrptnkc04 extends AbstractReport
{
    public string $pNgay_Ct1 = '';

    public string $pNgay_ct2 = '';

    /** TK phải thu (g.tk) — mặc định 131,111,112 theo ảnh. */
    public string $pDs_Tk_Pt = '131,111,112';

    /** TKDT hàng hoá (g.tk_du) — mặc định 5111 theo ảnh. */
    public string $pDs_Tk_Dt_Hh = '5111';

    /** TKDT thành phẩm (g.tk_du) — mặc định 5112 theo ảnh. */
    public string $pDs_Tk_Dt_Tp = '5112';

    /** TKDT dịch vụ (g.tk_du) — mặc định 5113 theo ảnh. */
    public string $pDs_Tk_Dt_Dv = '5113';

    public string $pMa_Nt = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ NHẬT KÝ BÁN HÀNG';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsGLRptNKC04::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pNgay_Ct1' => $this->pNgay_Ct1,
            'pNgay_ct2' => $this->pNgay_ct2,
            'pDs_Tk_Pt' => trim($this->pDs_Tk_Pt),
            'pDs_Tk_Dt_Hh' => trim($this->pDs_Tk_Dt_Hh),
            'pDs_Tk_Dt_Tp' => trim($this->pDs_Tk_Dt_Tp),
            'pDs_Tk_Dt_Dv' => trim($this->pDs_Tk_Dt_Dv),
            'pMa_Nt' => trim($this->pMa_Nt),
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

        $this->pNgay_Ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay_ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_Nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptnkc04', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
