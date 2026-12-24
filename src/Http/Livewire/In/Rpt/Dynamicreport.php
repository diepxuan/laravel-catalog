<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptBangGiaTB;
use Illuminate\Contracts\View\View;

/**
 * Task 461 — IN: Bảng giá trung bình (DynamicReport), menu 14.20.56.
 *
 * Route: `in.rpt.dynamicreport`.
 * Menu dùng DLL `DynamicReport` (form báo cáo động) nhưng `sysReportInfo`
 * map menuid `14.20.56` → SP `asINRptBangGiaTB` (rpt `BangGiaTB01.rpt`).
 *
 * SP: `asINRptBangGiaTB` (pMa_cty, pNgay1, pNgay2, pMa_kho, pMa_vt)
 * → 16.855 dòng (cty 001, kỳ 2026).
 */
class Dynamicreport extends AbstractReport
{
    public ?string $pNgay1 = null;
    public ?string $pNgay2 = null;
    public string $pMa_kho = '';
    public string $pMa_vt = '';

    protected function spClass(): string
    {
        return AsINRptBangGiaTB::class;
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
            'pMa_kho' => $this->pMa_kho,
            'pMa_vt' => $this->pMa_vt,
        ];
    }

    public function render(): View
    {
        return view('catalog::in.rpt.dynamicreport', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
