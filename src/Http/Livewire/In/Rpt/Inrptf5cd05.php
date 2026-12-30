<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptF5CD05_kho;
use Illuminate\Contracts\View\View;

/**
 * Task 500 — IN: F5 Báo cáo tồn kho cuối kỳ theo chỉ tiêu (INRptF5CD05_kho),
 * menu 14.80.23.
 *
 * Route: `in.rpt.inrptf5cd05` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asINRptF5CD05_kho` — **10 tham số**: `@pMa_cty, @pMa_vt, @pMa_kho,
 * @pMa_vitri, @pTk_vt, @pMa_nhvt, @pNgay, @pMa_nt, @pdvt, @pMa_lo`.
 * Comment SP: `@pMa_nt` mặc định `'VND'`; `@pdvt` — `0: kho, 1: mua, 2: ban`.
 *
 * 🔑 BUG ĐÃ SỬA Ở WRAPPER (PR #662, cherry-pick): `AsINRptF5CD05_kho::call()`
 * gửi thêm **`pNxt`, `pNgay1`, `pNgay2`** (SP chỉ 10 param) → SQL "has too many
 * arguments specified". Đã bỏ (cả `call()` + `callWithParams()`).
 *
 * Dữ liệu thật (cty 001): `pNgay='2026-12-31'`, các lọc khác rỗng → **0 dòng**
 * (tồn kho cuối kỳ theo chỉ tiêu — không có dữ liệu cho kỳ này).
 *
 * Form gốc: menu `14.80.23` (`dllName = Framework`) — menu F5 drilldown.
 */
class Inrptf5cd05 extends AbstractReport
{
    public string $pNgay = '';

    public string $pMa_vt = '';

    public string $pMa_kho = '';

    public string $pMa_vitri = '';

    public string $pTk_vt = '';

    public string $pMa_nhvt = '';

    public string $pMa_nt = '';

    /** 0: kho, 1: mua, 2: bán (comment SP @pdvt). */
    public string $pdvt = '0';

    public string $pMa_lo = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BÁO CÁO TỒN KHO CUỐI KỲ THEO CHỈ TIÊU';

    protected function initialiseFilters(): void
    {
        $this->pNgay = $this->pNgay ?: now()->toDateString();
    }

    protected function spClass(): string
    {
        return AsINRptF5CD05_kho::class;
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
            'pTk_vt' => trim($this->pTk_vt),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pNgay' => $this->pNgay,
            'pMa_nt' => trim($this->pMa_nt),
            'pdvt' => trim($this->pdvt),
            'pMa_lo' => trim($this->pMa_lo),
        ];
    }

    public function render(): View
    {
        return view('catalog::in.rpt.inrptf5cd05', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
