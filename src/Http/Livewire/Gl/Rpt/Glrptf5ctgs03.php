<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptF5CTGS03;
use Illuminate\Contracts\View\View;

/**
 * Task 141 — GL: F5 Sổ cái chứng từ ghi sổ (F5GLRptCTGS03), menu 02.80.41.
 *
 * Route: `gl.rpt.glrptf5ctgs03` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asGLRptF5CTGS03` — **7 tham số**: `@pMa_cty, @pNgay1, @pNgay2,
 * @pNgay_lo, @pSo_lo, @pTk, @pTk_du`.
 *
 * 🔑 Dữ liệu thật (cty 001):
 *   - 2026-12-01..2026-12-31 → **1374 dòng / 35 cột**
 *   - 2026-01-01..2026-12-31 → **42.292 dòng** (cap 300)
 *   - `pNgay_lo`/`pSo_lo` mà `pNgay1/pNgay2` rỗng → **0 dòng**
 *   - kỳ 2026-12 + `pTk='131'` → 443 dòng
 *   → bắt buộc có khoảng ngày.
 *
 * Form gốc: `frmGLRptF5CTGS03 : frmDrilldownReport` (drilldown, không form lọc).
 */
class Glrptf5ctgs03 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    /** Ngày lô — SP `@pNgay_lo`. */
    public string $pngay_lo = '';

    /** Số lô — SP `@pSo_lo`. */
    public string $pso_lo = '';

    public string $ptk = '';

    public string $ptk_du = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'SỔ CÁI CHỨNG TỪ GHI SỔ';

    protected function spClass(): string
    {
        return AsGLRptF5CTGS03::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pngay1,
            'pNgay2' => $this->pngay2,
            'pNgay_lo' => $this->pngay_lo,
            'pSo_lo' => $this->pso_lo,
            'pTk' => trim($this->ptk),
            'pTk_du' => trim($this->ptk_du),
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

        $this->pngay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pngay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    /**
     * SP tra 42.292 dong (ca nam 2026) -> gioi han 300 dong cho UI
     * (dong nhat Glrptf5th01/Glrptf5ctgs01).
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
        return view('catalog::gl.rpt.glrptf5ctgs03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
