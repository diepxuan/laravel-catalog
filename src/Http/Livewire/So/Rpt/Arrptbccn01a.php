<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN01a;

/**
 * ARRptBCCN01a — Sổ chi tiết công nợ nhiều khách hàng / nhiều nhà cung cấp.
 *
 * Menus (dùng chung 1 DLL ARRptBCCN01a):
 *   06.30.17 SO  so.rpt.arrptbccn01a063017
 *   06.30.41 SO  so.rpt.arrptbccn01a063041  (in liên tục)
 *   10.30.14 PO  po.rpt.arrptbccn01a103014
 *   10.30.27 PO  po.rpt.arrptbccn01a103027  (in liên tục)
 *
 * SP asARRptBCCN01a (6 params) → 434 dòng (cty 001, kỳ 2026).
 * Cột: ma_kh, ten_kh, dn_dk, dn_dk_nt, dc_dk, dc_dk_nt, ps_no, ps_co,
 *      ps_no_nt, ps_co_nt, dn_ck, dn_ck_nt, dc_ck, dc_ck_nt, tag, bold, has_sysmsg
 */
class Arrptbccn01a extends AbstractReport
{
    public ?string $pNgay1 = null;
    public ?string $pNgay2 = null;
    public ?string $Tk = '';
    public ?string $ma_kh = '';
    public ?string $ma_nt = '';

    protected function spClass(): string
    {
        return AsARRptBCCN01a::class;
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
            'ma_nt' => (string) $this->ma_nt,
        ];
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('catalog::so.rpt.arrptbccn01a', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
