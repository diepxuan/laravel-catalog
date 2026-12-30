<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptF5CT01;
use Illuminate\Contracts\View\View;

/**
 * Task 499 — IN: F5 Tổng hợp nhập/xuất - Sổ chi tiết vật tư (INRptF5CT01),
 * menu 14.80.10 (cùng SP cho menu 14.80.12).
 *
 * Route: `in.rpt.inrptf5ct01` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asINRptF5CT01` — **20 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pMa_vt,
 * @pMa_kho, @pMa_khon, @pMa_vitri, @pMa_kh, @pMa_bp, @pMa_hd, @pTk_du, @pMa_ct,
 * @pNxt, @pPSDC, @pMa_nhkh, @pMa_dangnx, @pMa_nhvt, @pTk_vt, @pMa_spct,
 * @pLoai_gd`.
 *
 * 🔑 Dữ liệu thật (cty 001, kỳ 2026-12, `pLoai_gd='0'`, `pNxt='2'`):
 * **466 dòng / 25 cột**.
 *
 * Form gốc: menu `14.80.10`/`14.80.12` (`dllName = Framework`) — menu F5
 * drilldown.
 */
class Inrptf5ct01 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    public string $pMa_vt = '';

    public string $pMa_kho = '';

    public string $pMa_khon = '';

    public string $pMa_vitri = '';

    public string $pMa_kh = '';

    public string $pMa_bp = '';

    public string $pMa_hd = '';

    public string $pTk_du = '';

    public string $pMa_ct = '';

    /** 1 = nhập, 2 = xuất (SP `@pNxt`). */
    public string $pNxt = '2';

    public string $pPSDC = '';

    public string $pMa_nhkh = '';

    public string $pMa_dangnx = '';

    public string $pMa_nhvt = '';

    public string $pTk_vt = '';

    public string $pMa_spct = '';

    public string $pLoai_gd = '0';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'TỔNG HỢP NHẬP/XUẤT - SỔ CHI TIẾT VẬT TƯ';

    protected function spClass(): string
    {
        return AsINRptF5CT01::class;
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
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_khon' => trim($this->pMa_khon),
            'pMa_vitri' => trim($this->pMa_vitri),
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_bp' => trim($this->pMa_bp),
            'pMa_hd' => trim($this->pMa_hd),
            'pTk_du' => trim($this->pTk_du),
            'pMa_ct' => trim($this->pMa_ct),
            'pNxt' => $this->pNxt,
            'pPSDC' => trim($this->pPSDC),
            'pMa_nhkh' => trim($this->pMa_nhkh),
            'pMa_dangnx' => trim($this->pMa_dangnx),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pTk_vt' => trim($this->pTk_vt),
            'pMa_spct' => trim($this->pMa_spct),
            'pLoai_gd' => trim($this->pLoai_gd),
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
        return view('catalog::in.rpt.inrptf5ct01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
