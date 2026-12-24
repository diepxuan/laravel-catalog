<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN03;

/**
 * ARRptBCCN03 — Tổng hợp số dư công nợ một tài khoản.
 *
 * Menus (dùng chung 1 DLL ARRptBCCN03):
 *   06.30.23 SO  so.rpt.arrptbccn03063023
 *   06.30.44 SO  so.rpt.arrptbccn03063044  (dư đầu)
 *   06.30.47 SO  so.rpt.arrptbccn03063047  (dư cuối)
 *   10.30.20 PO  po.rpt.arrptbccn03103020
 *   10.30.44 PO  po.rpt.arrptbccn03103044  (dư đầu)
 *   10.30.47 PO  po.rpt.arrptbccn03103047  (dư cuối)
 *
 * SP asARRptBCCN03 (9 params) → 434 dòng (cty 001, kỳ 2026).
 * LUU Y: SP dùng chung SQL động — truyền đủ 9 tham số (kể cả rỗng '').
 */
class Arrptbccn03 extends AbstractReport
{
    public ?string $pNgay1 = null;
    public ?string $pNgay2 = null;
    public ?string $Tk = '';
    public ?string $ma_kh = '';
    public ?string $ma_plkh1 = '';
    public ?string $ma_plkh2 = '';
    public ?string $ma_plkh3 = '';
    public ?string $ma_nt = 'VND';

    protected function spClass(): string
    {
        return AsARRptBCCN03::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'ma_cty' => (string) \CatalogService::company()->id,
            'Ngay1' => $this->pNgay1,
            'Ngay2' => $this->pNgay2,
            'Tk' => (string) $this->Tk,
            'ma_kh' => (string) $this->ma_kh,
            'ma_plkh1' => (string) $this->ma_plkh1,
            'ma_plkh2' => (string) $this->ma_plkh2,
            'ma_plkh3' => (string) $this->ma_plkh3,
            'ma_nt' => (string) $this->ma_nt,
        ];
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('catalog::so.rpt.arrptbccn03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
