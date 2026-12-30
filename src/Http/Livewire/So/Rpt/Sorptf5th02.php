<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptF5TH02;
use Illuminate\Contracts\View\View;

/**
 * Task 494 — SO: F5 Tổng hợp bán hàng theo kỳ (SORptF5TH02), menu 06.80.02.
 *
 * Route: `so.rpt.sorptf5th02` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asSORptF5TH02` — **8 tham số**: `@pma_cty, @pThang, @pNam, @pSo_ky,
 * @pLoai, @pLoai_CT, @pMa_nt, @pMa_vt` (chú ý `pma_cty` chữ thường).
 * Comment SP: `@pLoai` — `'THANG'` theo tháng / `'QUY'` theo quý / `'NAM'` theo năm.
 *
 * 🔑 BUG ĐÃ SỬA Ở WRAPPER (PR #662, cherry-pick): `AsSORptF5TH02::call()` gửi
 * thêm **`pKy`** (SP chỉ 8 param) → SQL "has too many arguments specified".
 * Sau khi bỏ `pKy` → **466 dòng / 15 cột** (cty 001, Thang=12, Nam=2026,
 * So_ky=1, Loai='THANG', Loai_CT='SO3').
 *
 * Form gốc: menu `06.80.02` (`dllName = Framework`) — menu F5 drilldown,
 * filter dựng từ 8 tham số SP.
 */
class Sorptf5th02 extends AbstractReport
{
    public int $pThang = 0;

    public int $pNam = 0;

    public int $pSo_ky = 1;

    /** 'THANG' theo tháng / 'QUY' theo quý / 'NAM' theo năm. */
    public string $pLoai = 'THANG';

    /** Mã loại chứng từ (vd SO3). */
    public string $pLoai_CT = '';

    public string $pMa_nt = '';

    public string $pMa_vt = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'TỔNG HỢP BÁN HÀNG THEO KỲ';

    protected function initialiseFilters(): void
    {
        $this->pThang = $this->pThang ?: (int) now()->month;
        $this->pNam = $this->pNam ?: (int) now()->year;
    }

    protected function spClass(): string
    {
        return AsSORptF5TH02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pThang' => $this->pThang,
            'pNam' => $this->pNam,
            'pSo_ky' => $this->pSo_ky,
            'pLoai' => trim($this->pLoai),
            'pLoai_CT' => trim($this->pLoai_CT),
            'pMa_nt' => trim($this->pMa_nt),
            'pMa_vt' => trim($this->pMa_vt),
        ];
    }

    public function render(): View
    {
        return view('catalog::so.rpt.sorptf5th02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
