<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptF5BCTC02CT;
use Illuminate\Contracts\View\View;

/**
 * Task 309 — GL: F5 Bảng cân đối kế toán - Sổ chi tiết chữ T một tài khoản
 * (GLRptF5BCTC02CT), menu 02.80.14.
 *
 * Route: `gl.rpt.glrptf5bctc02ct` (khai báo tường minh qua MENU_ROUTE_OVERRIDES
 * — menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asGLRptF5BCTC02CT` — **4 tham số**: `@pma_cty, @pTk, @pNgay1, @pNgay2`
 * (chú ý `pma_cty` chữ thường `cty` — đúng chính tả SP).
 *
 * 🔑 Dữ liệu thật (cty 001, kỳ 2026-12, `pTk=''`): **10 dòng / 8 cột**.
 *
 * Form gốc: `frmGLRptF5BCTC02CT : frmDrilldownReport` (drilldown, không form lọc).
 */
class Glrptf5bctc02ct extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    /** Tài khoản — SP `@pTk` (mẫu chữ T một tài khoản). */
    public string $ptk = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI KẾ TOÁN - SỔ CHI TIẾT CHỮ T MỘT TÀI KHOẢN';

    protected function spClass(): string
    {
        return AsGLRptF5BCTC02CT::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pTk' => trim($this->ptk),
            'pNgay1' => $this->pngay1,
            'pNgay2' => $this->pngay2,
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
        return view('catalog::gl.rpt.glrptf5bctc02ct', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
