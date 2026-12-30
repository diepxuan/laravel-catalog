<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsF5ARRptBCCN02;
use Illuminate\Contracts\View\View;

/**
 * Task 488 — GL: F5 Bảng cân đối phát sinh công nợ (F5ARRptBCCN02),
 * menu 02.80.17.
 *
 * Route: `gl.rpt.glrptf5bccn02` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asF5ARRptBCCN02` — **4 tham số**: `@ma_cty, @Tk, @Ngay1, @Ngay2`
 * (⚠️ `ma_cty` / `Tk` / `Ngay1` / `Ngay2` — KHÁC `pMa_cty`/`pTk` của
 * `asARRptBCCN02`; tên tham số đúng chính tả SP).
 *
 * 🔑 Dữ liệu thật (cty 001): kỳ 2026-12 `Tk=''` → **368 dòng / 18 cột**;
 * `Tk='131'` → **309 dòng**; kỳ 2026-01..12 → **440 dòng**.
 *
 * Form gốc: menu `02.80.17` trỏ `AsiaErp.UserInterface.frmF5ARRptBCCN02`
 * (không có DLL `F5ARRptBCCN02` riêng trong simba-docs; DLL gốc
 * `ARRptBCCN02.dll` + `frmARRptBCCN02` có sẵn) — menu F5 là drilldown.
 */
class Glrptf5bccn02 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    /** Tài khoản — SP `@Tk`. */
    public string $ptk = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ';

    protected function spClass(): string
    {
        return AsF5ARRptBCCN02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'ma_cty' => (string) \CatalogService::company()->id,
            'Tk' => trim($this->ptk),
            'Ngay1' => $this->pngay1,
            'Ngay2' => $this->pngay2,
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
        return view('catalog::gl.rpt.glrptf5bccn02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
