<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsAPRptBK01;

/**
 * Task 019 — AP: Bang ke hoa don phai tra (APRptBK01), menu 10.30.02.
 *
 * SP asAPRptBK01 — 19 tham so. Tra 1.519 dong (cty 001, ky 2026).
 *
 * LUU Y: SP dung SQL dong pattern `case when @pX = '' ...` ->
 * tham so NULL se loc sach 0 dong. Phai mac dinh '' (khong null).
 * Da kiem chung: ky 2026-12-01..12-31 -> 17 dong; ca nam 2026 -> 1.519 dong.
 */
class Aprptbk01 extends AbstractReport
{
    public ?string $pNgay1 = null;
    public ?string $pNgay2 = null;
    public ?string $pMa_kh = '';
    public ?string $pMa_vt = '';
    public ?string $pMa_nhvt = '';
    public ?string $pMa_kho = '';
    public ?string $pMa_lo = '';
    public ?string $pMa_phi = '';
    public ?string $pMa_spct = '';
    public ?string $pMa_bp = '';
    public ?string $pMa_nt = '';
    public ?string $pMa_hd = '';
    public ?string $pSo_PN = '';
    public ?string $pSoct1 = '';
    public ?string $pSoct2 = '';
    public ?string $pMa_plkh1 = '';
    public ?string $pMa_plkh2 = '';
    public ?string $pMa_plkh3 = '';

    /** Mẫu báo cáo (cboMau_bc). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo (txtTieu_De). */
    public string $pTieu_de = 'BẢNG KÊ HOÁ ĐƠN PHẢI TRẢ';

    protected function initialiseFilters(): void
    {
        $this->pNgay1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay2 ??= now()->endOfMonth()->toDateString();
    }

    protected function spClass(): string
    {
        return AsAPRptBK01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pMa_kh' => $this->pMa_kh,
            'pMa_vt' => $this->pMa_vt,
            'pMa_nhvt' => $this->pMa_nhvt,
            'pMa_kho' => $this->pMa_kho,
            'pMa_lo' => $this->pMa_lo,
            'pMa_phi' => $this->pMa_phi,
            'pMa_spct' => $this->pMa_spct,
            'pMa_bp' => $this->pMa_bp,
            'pMa_nt' => $this->pMa_nt,
            'pMa_hd' => $this->pMa_hd,
            'pSo_PN' => $this->pSo_PN,
            'pSoct1' => $this->pSoct1,
            'pSoct2' => $this->pSoct2,
            'pMa_plkh1' => $this->pMa_plkh1,
            'pMa_plkh2' => $this->pMa_plkh2,
            'pMa_plkh3' => $this->pMa_plkh3,
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $timer = \CatalogService::timer();
        $this->pNgay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('catalog::po.rpt.aprptbk01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
