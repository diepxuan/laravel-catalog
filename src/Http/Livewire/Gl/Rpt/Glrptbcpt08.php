<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCPT08;
use Illuminate\Contracts\View\View;

/**
 * Phân tích các chỉ tiêu tài chính (GLRptBCPT08, menu 02.50.18).
 *
 * Giao diện SimbaERP (ảnh `glrptbcpt08-phan-tich-chi-tieu-tai-chinh-loc.webp`):
 *   Mẫu báo cáo `1. Báo cáo phân tích chỉ tiêu tài chính`
 *   | Tiêu đề `BÁO CÁO PHÂN TÍCH CHỈ TIÊU TÀI CHÍNH`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026) | nút `Thực hiện` + `KB Công thức`
 *
 * SP `asGLRptBCPT08` (3 tham số): `@pma_cty, @pNgay1, @pNgay2` — form gốc
 * `LoadData()` = CompanyID, `txtNgay1`, `txtNgay2`.
 *
 * ⚠️ 0 dòng: SP đọc **`glfinreportdata`** (qua `glmaubctc06` 64 dòng) — bảng
 * số liệu tài chính **rỗng** → báo cáo luôn 0 dòng (không phải bug code).
 * Cùng lý do với task 289 (`GLRptBCPT03`).
 */
class Glrptbcpt08 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BÁO CÁO PHÂN TÍCH CHỈ TIÊU TÀI CHÍNH';

    protected function spClass(): string
    {
        return AsGLRptBCPT08::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $this->syncTimer();
    }

    /**
     * Dong bo ky bao cao tu bo chon ky (component.timer).
     */
    private function syncTimer(): void
    {
        $timer = \CatalogService::timer();

        $this->pNgay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbcpt08', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
