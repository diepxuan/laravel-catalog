<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptF5BCPT03;
use Illuminate\Contracts\View\View;

/**
 * Task 496 — SO: F5 Báo cáo chi tiết lãi lỗ theo mặt hàng (SORptF5BCPT03),
 * menu 06.80.17.
 *
 * Route: `so.rpt.sorptf5bcpt03` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asSORptF5BCPT03` — **23 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pMa_kh,
 * @pMa_nhkh, @pMa_vt, @pMa_nhvt, @pMa_kho, @pMa_bp, @pMa_nvkd, @pMa_hd,
 * @pMa_nhhd, @pMa_plkh1, @pMa_plkh2, @pMa_plkh3, @pMa_plvt1, @pMa_plvt2,
 * @pMa_plvt3, @pkhuyen_mai, @pTra_ck, @pHang_ban, @pTra_lai, @pMa_nt`.
 *
 * 🔑 Dữ liệu thật (cty 001, kỳ 2026-12, tất cả lọc rỗng): **466 dòng / 34 cột**.
 *
 * Form gốc: menu `06.80.17` (`dllName = Framework`) — menu F5 drilldown.
 */
class Sorptf5bcpt03 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pMa_kho = '';

    public string $pMa_bp = '';

    public string $pMa_nvkd = '';

    public string $pMa_hd = '';

    public string $pMa_nhhd = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    public string $pMa_plvt1 = '';

    public string $pMa_plvt2 = '';

    public string $pMa_plvt3 = '';

    public string $pkhuyen_mai = '';

    public string $pTra_ck = '';

    public string $pHang_ban = '';

    public string $pTra_lai = '';

    public string $pMa_nt = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BÁO CÁO CHI TIẾT LÃI LỖ THEO MẶT HÀNG';

    protected function spClass(): string
    {
        return AsSORptF5BCPT03::class;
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
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_nhkh' => trim($this->pMa_nhkh),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_bp' => trim($this->pMa_bp),
            'pMa_nvkd' => trim($this->pMa_nvkd),
            'pMa_hd' => trim($this->pMa_hd),
            'pMa_nhhd' => trim($this->pMa_nhhd),
            'pMa_plkh1' => trim($this->pMa_plkh1),
            'pMa_plkh2' => trim($this->pMa_plkh2),
            'pMa_plkh3' => trim($this->pMa_plkh3),
            'pMa_plvt1' => trim($this->pMa_plvt1),
            'pMa_plvt2' => trim($this->pMa_plvt2),
            'pMa_plvt3' => trim($this->pMa_plvt3),
            'pkhuyen_mai' => $this->pkhuyen_mai,
            'pTra_ck' => $this->pTra_ck,
            'pHang_ban' => $this->pHang_ban,
            'pTra_lai' => $this->pTra_lai,
            'pMa_nt' => trim($this->pMa_nt),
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
     * SP tra 466 dong (ky 12/2026) -> gioi han 300 dong cho UI.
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
        return view('catalog::so.rpt.sorptf5bcpt03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
