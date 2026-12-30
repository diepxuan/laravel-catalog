<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptLaiLoHopDong;
use Illuminate\Contracts\View\View;

/**
 * Task 497 — SO: F5 Báo cáo chi tiết lãi lỗ theo hợp đồng
 * (SORptLaiLoHopDong), menu 06.80.20.
 *
 * Route: `so.rpt.sorptlailohopdong` (khai báo tường minh qua
 * MENU_ROUTE_OVERRIDES — menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asSORptLaiLoHopDong` — **11 tham số**: `@pMa_cty, @pNgay1, @pNgay2,
 * @pMa_hd, @pMa_kh, @pTk_DT, @pTkDu_DT, @pPsNc_DT, @pTk_CP, @pTkDu_CP,
 * @pPsNc_CP`.
 *
 * 🔑 Dữ liệu thật (cty 001, kỳ 2026-12): tất cả lọc rỗng → **3 dòng / 18 cột**.
 *
 * Form gốc: menu `06.80.20` (`dllName = Framework`) — menu F5 drilldown.
 */
class Sorptlailohopdong extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    public string $pMa_hd = '';

    public string $pMa_kh = '';

    public string $pTk_DT = '';

    public string $pTkDu_DT = '';

    public string $pPsNc_DT = '';

    public string $pTk_CP = '';

    public string $pTkDu_CP = '';

    public string $pPsNc_CP = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BÁO CÁO CHI TIẾT LÃI LỖ THEO HỢP ĐỒNG';

    protected function spClass(): string
    {
        return AsSORptLaiLoHopDong::class;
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
            'pMa_hd' => trim($this->pMa_hd),
            'pMa_kh' => trim($this->pMa_kh),
            'pTk_DT' => trim($this->pTk_DT),
            'pTkDu_DT' => trim($this->pTkDu_DT),
            'pPsNc_DT' => trim($this->pPsNc_DT),
            'pTk_CP' => trim($this->pTk_CP),
            'pTkDu_CP' => trim($this->pTkDu_CP),
            'pPsNc_CP' => trim($this->pPsNc_CP),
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
        return view('catalog::so.rpt.sorptlailohopdong', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
