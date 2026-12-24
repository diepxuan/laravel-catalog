<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS06;
use Illuminate\Contracts\View\View;

/**
 * Task 127 — FA: Báo cáo tăng giảm tài sản cố định (FARptBCTS06), menu 20.20.17.
 *
 * Route: `fa.rpt.farptbcts06`.
 *
 * SP `asFARptBCTS06` (6 params) trả **2 result set** — rowset đầu 0 cột
 * (temporary table #Kq) → gọi `DB::select()` bị lỗi "The active result for
 * the query contains no fields". Wrapper đã thêm `callWithDataSets()` dùng
 * PDO rowset loop để đọc hết.
 *
 * Kết quả: cty 001 = 0 dòng (dữ liệu kỳ 2026), cty 002 = 2 dòng.
 */
class Farptbcts06 extends AbstractReport
{
    public ?string $pNgay1 = null;
    public ?string $pNgay2 = null;
    public string $pMa_bpsd = '';
    public string $pMa_phi = '';
    public string $pMa_spct = '';

    protected function spClass(): string
    {
        return AsFARptBCTS06::class;
    }

    protected function usesDataSets(): bool
    {
        return true;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pNgay_Dk' => $this->pNgay1,
            'pNgay_Ck' => $this->pNgay2,
            'pMa_bpsd' => $this->pMa_bpsd,
            'pMa_phi' => $this->pMa_phi,
            'pMa_spct' => $this->pMa_spct,
        ];
    }

    public function render(): View
    {
        return view('catalog::fa.rpt.farptbcts06', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
