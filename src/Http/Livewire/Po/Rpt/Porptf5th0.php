<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsPORptF5TH0;
use Illuminate\Contracts\View\View;

/**
 * Task 078 — PO: F5 Các báo cáo tổng hợp cho phân hệ mua hàng (PORptF5TH0),
 * menu 10.80.05.
 *
 * Route: `po.rpt.porptf5th0` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asPORptF5TH0` — **25 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pMa_ct,
 * @pMa_kh, @pMa_nhkh, @pMa_plkh1, @pMa_plkh2, @pMa_plkh3, @pMa_vt, @pMa_nhvt,
 * @pTk_vt, @pMa_plvt1, @pMa_plvt2, @pMa_plvt3, @pMa_kho, @pMa_Bp, @pMa_Nvkd,
 * @pMa_Hd, @pMa_nhhd, @pMa_Httt, @pMa_vitri, @pMa_nt, @pTrang_thai, @pMa_TT`.
 *
 * 🔑 Dữ liệu thật (cty 001, kỳ 2026-12): base payload → **48 dòng / 20 cột**.
 *
 * Form gốc: `frmPORptF5TH0 : frmDrilldownReport` (drilldown tổng hợp PO).
 */
class Porptf5th0 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    public string $pMa_ct = '';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pTk_vt = '';

    public string $pMa_plvt1 = '';

    public string $pMa_plvt2 = '';

    public string $pMa_plvt3 = '';

    public string $pMa_kho = '';

    public string $pMa_Bp = '';

    public string $pMa_Nvkd = '';

    public string $pMa_Hd = '';

    public string $pMa_nhhd = '';

    public string $pMa_Httt = '';

    public string $pMa_vitri = '';

    public string $pMa_nt = '';

    public string $pTrang_thai = '';

    public string $pMa_TT = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'CÁC BÁO CÁO TỔNG HỢP CHO PHÂN HỆ MUA HÀNG';

    protected function spClass(): string
    {
        return AsPORptF5TH0::class;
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
            'pMa_ct' => trim($this->pMa_ct),
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_nhkh' => trim($this->pMa_nhkh),
            'pMa_plkh1' => trim($this->pMa_plkh1),
            'pMa_plkh2' => trim($this->pMa_plkh2),
            'pMa_plkh3' => trim($this->pMa_plkh3),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pTk_vt' => trim($this->pTk_vt),
            'pMa_plvt1' => trim($this->pMa_plvt1),
            'pMa_plvt2' => trim($this->pMa_plvt2),
            'pMa_plvt3' => trim($this->pMa_plvt3),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_Bp' => trim($this->pMa_Bp),
            'pMa_Nvkd' => trim($this->pMa_Nvkd),
            'pMa_Hd' => trim($this->pMa_Hd),
            'pMa_nhhd' => trim($this->pMa_nhhd),
            'pMa_Httt' => trim($this->pMa_Httt),
            'pMa_vitri' => trim($this->pMa_vitri),
            'pMa_nt' => trim($this->pMa_nt),
            'pTrang_thai' => trim($this->pTrang_thai),
            'pMa_TT' => trim($this->pMa_TT),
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
        return view('catalog::po.rpt.porptf5th0', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
