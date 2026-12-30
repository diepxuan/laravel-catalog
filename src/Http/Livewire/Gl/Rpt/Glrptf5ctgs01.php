<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptF5CTGS01;
use Illuminate\Contracts\View\View;

/**
 * Task 311 — GL: F5 Sổ đăng ký chứng từ ghi sổ (F5GLRptCTGS01), menu 02.80.35.
 *
 * Route: `gl.rpt.glrptf5ctgs01` (khai báo tường minh — menu F5 có `type=''`
 * nên KHÔNG tự sinh route qua SimbaMenuRouteMetadata).
 *
 * SP `asGLRptF5CTGS01` — **7 tham số**: `@pMa_cty, @pNgay_lo, @pSo_lo, @pTk,
 * @pTk_du, @pNgay1, @pNgay2` = lời gọi mẫu trong SP (`'999', '2012/01/31',
 * 'BN.000000001', '', '', '2012/01/01', '2012/01/31'`).
 *
 * ⚠️ **KHÔNG** dùng `pMa_cty` mà là `pMa_cty` (chữ thường `cty`) —
 * đúng chính tả SP.
 *
 * 🔑 Dữ liệu thật (cty 001):
 *   - `pNgay1/pNgay2` (khoảng ngày) + `pNgay_lo=''`, `pSo_lo=''` → **1374 dòng / 35 cột**
 *   - CHỈ `pNgay_lo`/`pSo_lo` (ngày/số lô) mà `pNgay1/pNgay2` rỗng → **0 dòng**
 *   - `pTk='131'` với `pNgay1/pNgay2` rỗng → 0 dòng
 *   → phải có **khoảng ngày `pNgay1..pNgay2`**; `pNgay_lo`/`pSo_lo`/`pTk`/
 *     `pTk_du` là bộ lọc bổ sung.
 */
class Glrptf5ctgs01 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    /** Ngày lô — lọc theo `glct.ngay_lo` (SP `@pNgay_lo`). */
    public string $pngay_lo = '';

    /** Số lô — lọc theo `glct.so_lo` (SP `@pSo_lo`). */
    public string $pso_lo = '';

    public string $ptk = '';

    public string $ptk_du = '';

    /** Tiêu đề báo cáo (F5 drilldown — không có form lọc riêng). */
    public string $pTieu_de = 'SỔ ĐĂNG KÝ CHỨNG TỪ GHI SỔ';

    protected function spClass(): string
    {
        return AsGLRptF5CTGS01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay_lo' => $this->pngay_lo,
            'pSo_lo' => $this->pso_lo,
            'pTk' => trim($this->ptk),
            'pTk_du' => trim($this->ptk_du),
            'pNgay1' => $this->pngay1,
            'pNgay2' => $this->pngay2,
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

        $this->pngay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pngay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    /**
     * SP tra 1374 dong (ky thang 12/2026) -> gioi han 300 dong cho UI
     * (dong nhat voi Glrptf5th01).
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
        return view('catalog::gl.rpt.glrptf5ctgs01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
