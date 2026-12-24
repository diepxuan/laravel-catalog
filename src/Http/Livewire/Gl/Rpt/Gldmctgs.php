<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLGetDMCTGS;
use Illuminate\Contracts\View\View;

/**
 * Task 472 — GL: Khai báo cách đánh chứng từ ghi sổ (GLDMCTGS), menu 02.20.02.
 *
 * Route: `gl.rpt.gldmctgs`.
 *
 * SP `asGLGetDMCTGS` (pMa_cty, pMa_ct) → **26 dòng** cả 2 cty (cty 001 + 002).
 *
 * Cột: tag, ma_cty, ma_ct, tk, ten_tk, ten_ctgs, so_hieu, ngay, stt, ksd,
 *      cuser, cdate, luser, ldate
 */
class Gldmctgs extends AbstractReport
{
    public string $pMa_ct = '';

    protected function spClass(): string
    {
        return AsGLGetDMCTGS::class;
    }

    /**
     * SP asGLGetDMCTGS khong co tham so ngay -> bo validation ngay.
     */
    protected function validateReport(): void
    {
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pMa_ct' => $this->pMa_ct,
        ];
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.gldmctgs', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
