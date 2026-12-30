<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsPORptF5TH02;
use Illuminate\Contracts\View\View;

/**
 * Task 495 — PO: F5 Tổng hợp mua hàng theo kỳ (PORptF5TH02), menu 10.80.08.
 *
 * Route: `po.rpt.porptf5th02` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asPORptF5TH02` — **8 tham số**: `@pma_cty, @pLoai, @pMa_ct, @pThang,
 * @pNam, @pSo_ky, @pMa_nt, @pMa_vt` (⚠️ `pma_cty` chữ thường).
 * Comment SP: `@pLoai` — `'THANG'` theo tháng / `'QUY'` theo quý / `'NAM'` theo
 * năm; `@pMa_ct` mẫu `'PO2'`.
 *
 * 🔑 BUG ĐÃ SỬA Ở WRAPPER (PR #662, cherry-pick): `AsPORptF5TH02::call()` gửi
 * thêm **`pKy`** (SP chỉ 8 param) → SQL "has too many arguments specified".
 * Đã bỏ `pKy` (cả `call()` và `callWithParams()`).
 *
 * Form gốc: menu `10.80.08` (`dllName = Framework`) — menu F5 drilldown.
 */
class Porptf5th02 extends AbstractReport
{
    public string $pLoai = 'THANG';

    /** Mã chứng từ — mẫu SP: `PO2`. */
    public string $pMa_ct = '';

    public int $pThang = 0;

    public int $pNam = 0;

    public int $pSo_ky = 1;

    public string $pMa_nt = '';

    public string $pMa_vt = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'TỔNG HỢP MUA HÀNG THEO KỲ';

    protected function initialiseFilters(): void
    {
        $this->pThang = $this->pThang ?: (int) now()->month;
        $this->pNam = $this->pNam ?: (int) now()->year;
    }

    protected function spClass(): string
    {
        return AsPORptF5TH02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pLoai' => trim($this->pLoai),
            'pMa_ct' => trim($this->pMa_ct),
            'pThang' => $this->pThang,
            'pNam' => $this->pNam,
            'pSo_ky' => $this->pSo_ky,
            'pMa_nt' => trim($this->pMa_nt),
            'pMa_vt' => trim($this->pMa_vt),
        ];
    }

    public function render(): View
    {
        return view('catalog::po.rpt.porptf5th02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
