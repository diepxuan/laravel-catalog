<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT04;
use Illuminate\Contracts\View\View;

/**
 * Tờ khai thuế thu nhập doanh nghiệp tạm tính (GLRptBCT04).
 *
 * 4 tham số: pMa_Cty, pNgay1, pNgay2, pMau — docs, wrapper khớp nhau.
 */
class Glrptbct04 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    public string $pMau = '01';

    /** Tiêu đề báo cáo (txtTieu_De). */
    public string $pTieu_de = 'TỜ KHAI THUẾ THU NHẬP DOANH NGHIỆP TẠM TÍNH';

    protected function initialiseFilters(): void
    {
        $this->pNgay1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay2 ??= now()->endOfMonth()->toDateString();
    }

    protected function spClass(): string
    {
        return AsGLRptBCT04::class;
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
            'pMau' => trim($this->pMau),
        ];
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
        return view('catalog::gl.rpt.glrptbct04', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
