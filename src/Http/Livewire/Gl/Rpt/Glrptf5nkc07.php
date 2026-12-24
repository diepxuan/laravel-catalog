<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsF5GLRptNKC07;
use Illuminate\Contracts\View\View;

/**
 * Task 487 — GL: F5 Sổ chữ T một tài khoản (F5GLRptNKC07), menu 02.80.08.
 *
 * Route: `gl.rpt.glrptf5nkc07` (khai bao qua MENU_ROUTE_OVERRIDES — menu
 * `type=''` nen KHONG tu sinh route).
 *
 * SP `asF5GLRptNKC07` (5 tham so: pMa_Cty, pTk, Ngay_ct1, Ngay_ct2, pMa_nt)
 * → **24 dong (cty 001) / 7 dong (cty 002)**, 14 cot.
 *
 * Luu y: ten tham so SP la `Ngay_ct1`/`Ngay_ct2` (KHONG co tien to `p`) —
 * phai giu dung chu hoa/thuong theo wrapper.
 */
class Glrptf5nkc07 extends AbstractReport
{
    public string $pTk = '';

    public string $Ngay_ct1 = '';

    public string $Ngay_ct2 = '';

    public string $pMa_nt = '';

    protected function spClass(): string
    {
        return AsF5GLRptNKC07::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pTk' => $this->pTk,
            'Ngay_ct1' => $this->Ngay_ct1,
            'Ngay_ct2' => $this->Ngay_ct2,
            'pMa_nt' => $this->pMa_nt,
        ];
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptf5nkc07', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
