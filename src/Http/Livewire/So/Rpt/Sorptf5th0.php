<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptF5TH0;
use Illuminate\Contracts\View\View;

/**
 * Task 203 — SO: F5 Các báo cáo tổng hợp của phân hệ bán hàng (SORptF5TH0),
 * menu 06.80.14.
 *
 * Route: `so.rpt.sorptf5th0` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asSORptF5TH0` — **28 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pMa_ct,
 * @pMa_kh, @pMa_nhkh, @pMa_plkh1, @pMa_plkh2, @pMa_plkh3, @pMa_vt, @pMa_nhvt,
 * @pTk_vt, @pMa_plvt1, @pMa_plvt2, @pMa_plvt3, @pMa_kho, @pMa_Bp, @pMa_Nvkd,
 * @pMa_Hd, @pMa_nhhd, @pMa_Httt, @pHang_ban, @pkhuyen_mai, @pTra_ck, @pTra_lai,
 * @pMa_nt, @pDvt, @pMa_tt`.
 *
 * 🔑 Dữ liệu thật (cty 001, kỳ 2026-12): `pHang_ban=''` → **474 dòng / 31 cột**;
 * cùng đó 3 checkbox `'1'` + `pTra_lai='0'` → cũng 474 dòng (KHÔNG down như
 * `asSORptF5BCPT06` — TH0 không có đoạn set `-1`).
 *
 * Form gốc: `frmSORptF5TH0 : frmDrilldownReport` (drilldown tổng hợp SO).
 */
class Sorptf5th0 extends AbstractReport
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

    public string $pHang_ban = '';

    public string $pkhuyen_mai = '';

    public string $pTra_ck = '';

    public string $pTra_lai = '';

    public string $pMa_nt = '';

    public string $pDvt = '';

    public string $pMa_tt = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'CÁC BÁO CÁO TỔNG HỢP CỦA PHÂN HỆ BÁN HÀNG';

    protected function spClass(): string
    {
        return AsSORptF5TH0::class;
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
            'pHang_ban' => $this->pHang_ban,
            'pkhuyen_mai' => $this->pkhuyen_mai,
            'pTra_ck' => $this->pTra_ck,
            'pTra_lai' => $this->pTra_lai,
            'pMa_nt' => trim($this->pMa_nt),
            'pDvt' => trim($this->pDvt),
            'pMa_tt' => trim($this->pMa_tt),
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
     * SP tra 474 dong (ky 12/2026) -> gioi han 300 dong cho UI.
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
        return view('catalog::so.rpt.sorptf5th0', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
