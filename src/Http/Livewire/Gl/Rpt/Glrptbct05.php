<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT05;
use Illuminate\Contracts\View\View;

/**
 * To khai quyet toan thue TNDN.
 *
 * SP `asGLRptBCT05` — 4 tham so, doi chieu simba-docs + wrapper.
 */
class Glrptbct05 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    public int $pMau = 0;

    /** Tiêu đề báo cáo (txtTieu_De). */
    public string $pTieu_de = 'TỜ KHAI QUYẾT TOÁN THUẾ THU NHẬP DOANH NGHIỆP';

    protected function initialiseFilters(): void
    {
        $this->pNgay1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay2 ??= now()->endOfMonth()->toDateString();
    }
    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pMau' => $this->pMau,
        ];
    }

    protected function spClass(): string
    {
        return AsGLRptBCT05::class;
    }

    /**
     * Gioi han 300 dong (nhat quan cac report khac).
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
        return view('catalog::gl.rpt.glrptbct05', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
