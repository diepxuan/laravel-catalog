<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptF5CTGS02;
use Illuminate\Contracts\View\View;

/**
 * Task 312 — GL: F5 Chứng từ ghi sổ (F5GLRptCTGS02), menu 02.80.38.
 *
 * Route: `gl.rpt.glrptf5ctgs02` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asGLRptF5CTGS02` — **5 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pNgay_lo,
 * @pSo_lo` (mẫu trong SP: `'001', '01/01/2012', '01/31/2012', '01/31/2012',
 * 'BC.000000001'`).
 *
 * 🔑 Dữ liệu thật (cty 001):
 *   - kỳ 2026-12-01..2026-12-31 → **10 dòng / 9 cột**
 *   - kỳ 2026-01-01..2026-12-31 → **19 dòng**
 *   - `pNgay_lo`/`pSo_lo` mà `pNgay1/pNgay2` rỗng → **0 dòng**
 *   → bắt buộc có khoảng ngày.
 *
 * Form gốc: `frmGLRptF5CTGS02 : frmDrilldownReport` (drilldown, không form lọc).
 */
class Glrptf5ctgs02 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    /** Ngày lô — SP `@pNgay_lo`. */
    public string $pngay_lo = '';

    /** Số lô — SP `@pSo_lo`. */
    public string $pso_lo = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'CHỨNG TỪ GHI SỔ';

    protected function spClass(): string
    {
        return AsGLRptF5CTGS02::class;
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

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptf5ctgs02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
