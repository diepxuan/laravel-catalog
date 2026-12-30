<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptF5THN02;
use Illuminate\Contracts\View\View;

/**
 * Task 492 — IN: F5 Tổng hợp hàng nhập kho hai chỉ tiêu (INRptF5THN02),
 * menu 14.80.14.
 *
 * Route: `in.rpt.inrptf5thn02` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asINRptF5THN02` — **27 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pGroup,
 * @pDetail, @pMa_kh, @pMa_NhKH, @pMa_PLKH1, @pMa_PLKH2, @pMa_PLKH3, @pLoai_pn,
 * @pMa_Hd, @pMa_vt, @pMa_kho, @pMa_vitri, @pMa_bp, @pMa_spct, @pTK_VT,
 * @pTk_Du, @pNhom_VT, @pPSDC, @pMa_dangnx, @pMa_NT, @pDVT, @pLoai_gd,
 * @pGroup_Value, @pDetail_Value` (wrapper đã đủ).
 *
 * Default trong SP: `@pGroup = 'MA_KH'`, `@pDetail = 'MA_VT'`.
 *
 * 🔑 Dữ liệu thật (cty 001, kỳ 2026-12): **56 dòng / 32 cột** (cả khi `pGroup`/
 * `pDetail` để `''` — SP vẫn trả 56 dòng).
 *
 * Form gốc: menu `14.80.14` (`dllName = INRptF5THN02`) — không có DLL
 * `INRptF5THN02` trong simba-docs → menu F5 drilldown, filter dựng từ SP.
 */
class Inrptf5thn02 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    public string $pGroup = 'MA_KH';

    public string $pDetail = 'MA_VT';

    public string $pMa_kh = '';

    public string $pMa_NhKH = '';

    public string $pMa_PLKH1 = '';

    public string $pMa_PLKH2 = '';

    public string $pMa_PLKH3 = '';

    public string $pLoai_pn = '';

    public string $pMa_Hd = '';

    public string $pMa_vt = '';

    public string $pMa_kho = '';

    public string $pMa_vitri = '';

    public string $pMa_bp = '';

    public string $pMa_spct = '';

    public string $pTK_VT = '';

    public string $pTk_Du = '';

    public string $pNhom_VT = '';

    public string $pPSDC = '';

    public string $pMa_dangnx = '';

    public string $pMa_NT = '';

    public string $pDVT = '';

    public string $pLoai_gd = '';

    public string $pGroup_Value = '';

    public string $pDetail_Value = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'TỔNG HỢP HÀNG NHẬP KHO HAI CHỈ TIÊU';

    protected function spClass(): string
    {
        return AsINRptF5THN02::class;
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
            'pGroup' => trim($this->pGroup),
            'pDetail' => trim($this->pDetail),
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_NhKH' => trim($this->pMa_NhKH),
            'pMa_PLKH1' => trim($this->pMa_PLKH1),
            'pMa_PLKH2' => trim($this->pMa_PLKH2),
            'pMa_PLKH3' => trim($this->pMa_PLKH3),
            'pLoai_pn' => trim($this->pLoai_pn),
            'pMa_Hd' => trim($this->pMa_Hd),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_vitri' => trim($this->pMa_vitri),
            'pMa_bp' => trim($this->pMa_bp),
            'pMa_spct' => trim($this->pMa_spct),
            'pTk_VT' => trim($this->pTK_VT),
            'pTk_Du' => trim($this->pTk_Du),
            'pNhom_VT' => trim($this->pNhom_VT),
            'pPSDC' => trim($this->pPSDC),
            'pMa_dangnx' => trim($this->pMa_dangnx),
            'pMa_NT' => trim($this->pMa_NT),
            'pDVT' => trim($this->pDVT),
            'pLoai_gd' => trim($this->pLoai_gd),
            'pGroup_Value' => trim($this->pGroup_Value),
            'pDetail_Value' => trim($this->pDetail_Value),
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
        return view('catalog::in.rpt.inrptf5thn02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
