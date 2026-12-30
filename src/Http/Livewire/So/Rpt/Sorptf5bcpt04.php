<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptF5BCPT04;
use Illuminate\Contracts\View\View;

/**
 * Task 491 — SO: F5 Báo cáo doanh số bán hàng theo nhân viên/bộ phận
 * (SORptF5BCPT04), menu 06.80.11.
 *
 * Route: `so.rpt.sorptf5bcpt04` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asSORptF5BCPT04` — **15 tham số**: `@pMa_cty, @pMa_kh, @pMa_nhkh,
 * @pMa_vt, @pMa_nhvt, @pMa_kho, @pMa_Bp, @pMa_Nvkd, @pMa_Hd, @pkhuyen_mai,
 * @pTra_ck, @pHang_ban, @pTra_lai, @pNgay1, @pNgay2`.
 *
 * 🔑 LƯU Ý THỨ TỰ THAM SỐ: 2 tham số ngày `@pNgay1, @pNgay2` nằm **CUỐI**
 * (khác các SP khác thường ở đầu) — payload phải đúng tên.
 *
 * 🔑 Dữ liệu thật (cty 001, kỳ 2026-12): base (checkbox `''`) → **466 dòng /
 * 29 cột**; 3 checkbox `'1'` + `pTra_lai='0'` → cũng **466 dòng** (SP này KHÔNG
 * có logic set `'-1'` như `asSORptF5BCPT06`).
 *
 * Form gốc: `frmSORptF5BCPT04 : frmDrilldownReport` (drilldown từ SORptBCPT04 —
 * xem task 057).
 */
class Sorptf5bcpt04 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pMa_kho = '';

    public string $pMa_Bp = '';

    public string $pMa_Nvkd = '';

    public string $pMa_Hd = '';

    public string $pkhuyen_mai = '';

    public string $pTra_ck = '';

    public string $pHang_ban = '';

    public string $pTra_lai = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BÁO CÁO DOANH SỐ BÁN HÀNG THEO NHÂN VIÊN/BỘ PHẬN';

    protected function spClass(): string
    {
        return AsSORptF5BCPT04::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_nhkh' => trim($this->pMa_nhkh),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_Bp' => trim($this->pMa_Bp),
            'pMa_Nvkd' => trim($this->pMa_Nvkd),
            'pMa_Hd' => trim($this->pMa_Hd),
            'pkhuyen_mai' => $this->pkhuyen_mai,
            'pTra_ck' => $this->pTra_ck,
            'pHang_ban' => $this->pHang_ban,
            'pTra_lai' => $this->pTra_lai,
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
        return view('catalog::so.rpt.sorptf5bcpt04', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
