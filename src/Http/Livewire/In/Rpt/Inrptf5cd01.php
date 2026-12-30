<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptF5CD01;
use Illuminate\Contracts\View\View;

/**
 * Task 501 — IN: F5 Thẻ kho/Sổ chi tiết vật tư in tất cả (INRptF5CD01),
 * menu 14.80.08 + 14.80.09 (cùng SP).
 *
 * Route: `in.rpt.inrptf5cd01` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asINRptF5CD01` — **10 tham số**: `@pMa_cty, @pMa_vt, @pMa_kho, @pMa_vitri,
 * @pMa_lo, @pTk_vt, @pNgay1, @pNgay2, @pNxt, @pPSDC`.
 *
 * 🔑 WHERE dùng **`ma_vt = @pMa_vt`** (EXACT match, không LIKE!) → `@pMa_vt`
 * rỗng ⇒ 0 dòng. Các cột khác `LIKE @x + '%'`. SP join `indmvt` (ton_kho='1').
 * Test: `pMa_vt='ANHDD08'`, `pNgay2='2026-12-31'` → **0 dòng** (afGetTonCuoiVt
 * có 1 dòng nhưng `indmvt` cty 001 không có ANHDD08 → join hết).
 *
 * Form gốc: menu `14.80.08`/`14.80.09` (`dllName = Framework`) — menu F5 drilldown.
 */
class Inrptf5cd01 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    public string $pMa_vt = '';

    public string $pMa_kho = '';

    public string $pMa_vitri = '';

    public string $pMa_lo = '';

    public string $pTk_vt = '';

    /** 1 = nhập, 2 = xuất. */
    public string $pNxt = '1';

    public string $pPSDC = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'THẺ KHO / SỔ CHI TIẾT VẬT TƯ';

    protected function spClass(): string
    {
        return AsINRptF5CD01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_vitri' => trim($this->pMa_vitri),
            'pMa_lo' => trim($this->pMa_lo),
            'pTk_vt' => trim($this->pTk_vt),
            'pNgay1' => $this->pngay1,
            'pNgay2' => $this->pngay2,
            'pNxt' => $this->pNxt,
            'pPSDC' => trim($this->pPSDC),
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
        return view('catalog::in.rpt.inrptf5cd01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
