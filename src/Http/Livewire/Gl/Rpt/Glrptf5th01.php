<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptF5TH01;
use Illuminate\Contracts\View\View;

/**
 * Task 486 — GL: F5 Bảng kê chứng từ tổng hợp phát sinh (F5GLRptTH01), menu 02.80.02.
 *
 * Route: `gl.rpt.glrptf5th01` (khai báo tường minh — menu có `type=''` nên
 * KHÔNG tự sinh route qua SimbaMenuRouteMetadata).
 *
 * SP `asGLRptF5TH01` (20 tham số) → **22 dòng (cty 001)** / 28 cột.
 */
class Glrptf5th01 extends AbstractReport
{
    public string $pngay_ct1 = '';

    public string $pngay_ct2 = '';

    public string $pma_ct = '';

    public string $ptk = '';

    public string $ptk_du = '';

    public string $pma_kh = '';

    public string $pma_plkh1 = '';

    public string $pma_plkh2 = '';

    public string $pma_plkh3 = '';

    public string $pso_ct1 = '';

    public string $pso_ct2 = '';

    public string $pma_nt = '';

    public string $pma_hd = '';

    public string $pma_phi = '';

    public string $pdien_giai = '';

    public string $pma_bp = '';

    public string $pma_spct = '';

    public string $pma_lo = '';

    public string $pNo_co = '';

    protected function spClass(): string
    {
        return AsGLRptF5TH01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pngay_ct1' => $this->pngay_ct1,
            'pngay_ct2' => $this->pngay_ct2,
            'pma_ct' => $this->pma_ct,
            'ptk' => $this->ptk,
            'ptk_du' => $this->ptk_du,
            'pma_kh' => $this->pma_kh,
            'pma_plkh1' => $this->pma_plkh1,
            'pma_plkh2' => $this->pma_plkh2,
            'pma_plkh3' => $this->pma_plkh3,
            'pso_ct1' => $this->pso_ct1,
            'pso_ct2' => $this->pso_ct2,
            'pma_nt' => $this->pma_nt,
            'pma_hd' => $this->pma_hd,
            'pma_phi' => $this->pma_phi,
            'pdien_giai' => $this->pdien_giai,
            'pma_bp' => $this->pma_bp,
            'pma_spct' => $this->pma_spct,
            'pma_lo' => $this->pma_lo,
            'pNo_co' => $this->pNo_co,
        ];
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptf5th01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }

    /**
     * Gioi han 300 dong hien thi — SP tra **42.152 dong** (du lieu ca nam) qua
     * lon cho Livewire snapshot (payload bi cat -> bang rong).
     */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }
}
