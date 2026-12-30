<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC05;
use Illuminate\Contracts\View\View;

/**
 * Sổ nhật ký mua hàng (GLRptNKC05, menu 02.25.17).
 *
 * Giao diện SimbaERP (ảnh `glrptnkc05-so-nhat-ky-mua-hang-loc.webp`):
 *   Mẫu báo cáo `1. Sổ nhật ký mua hàng` | Tiêu đề `SỔ NHẬT KÝ MUA HÀNG`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | TK hàng hoá [156] | TK NVL [152] | TK kho khác [153,151]
 *   | TK phải trả [331,111,112] | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * ⚠️ Đối chiếu SP (OBJECT_DEFINITION asGLRptNKC05):
 *   @pDs_Tk_hh   -> g.tk    (TK hàng hoá)
 *   @pDs_Tk_Nvl  -> g.tk    (TK nguyên vật liệu)
 *   @pDs_Tk_khac -> g.tk    (TK kho khác)
 *   @pDs_Tk_pt   -> g.tk_du (TK phải trả — đối ứng)
 *
 * Hiệu quả default (cty 001, kỳ 2026-12):
 *   default theo ảnh → **9 dòng**; để trống hết → 1 dòng (chỉ dòng tổng).
 */
class Glrptnkc05 extends AbstractReport
{
    public string $pNgay_Ct1 = '';

    public string $pNgay_Ct2 = '';

    /** TK hàng hoá (g.tk) — mặc định 156 theo ảnh gốc. */
    public string $pDs_Tk_hh = '156';

    /** TK nguyên vật liệu (g.tk) — mặc định 152 theo ảnh gốc. */
    public string $pDs_Tk_Nvl = '152';

    /** TK kho khác (g.tk) — mặc định 153,151 theo ảnh gốc. */
    public string $pDs_Tk_khac = '153,151';

    /** TK phải trả (g.tk_du) — mặc định 331,111,112 theo ảnh gốc. */
    public string $pDs_Tk_pt = '331,111,112';

    public string $pMa_Nt = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ NHẬT KÝ MUA HÀNG';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function initialiseFilters(): void
    {
        // Default ma TK theo ảnh glrptnkc05-so-nhat-ky-mua-hang-loc.webp
        $this->pNgay_Ct1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay_Ct2 ??= now()->endOfMonth()->toDateString();
        $this->pDs_Tk_hh ??= '156';
        $this->pDs_Tk_Nvl ??= '152';
        $this->pDs_Tk_khac ??= '153,151';
        $this->pDs_Tk_pt ??= '331,111,112';
        $this->pMa_Nt ??= 'VND';
    }

    protected function spClass(): string
    {
        return AsGLRptNKC05::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pNgay_Ct1' => $this->pNgay_Ct1,
            'pNgay_Ct2' => $this->pNgay_Ct2,
            'pDs_Tk_pt' => trim($this->pDs_Tk_pt),
            'pDs_Tk_hh' => trim($this->pDs_Tk_hh),
            'pDs_Tk_Nvl' => trim($this->pDs_Tk_Nvl),
            'pDs_Tk_khac' => trim($this->pDs_Tk_khac),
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
        $this->pNgay_Ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_Nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptnkc05', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
