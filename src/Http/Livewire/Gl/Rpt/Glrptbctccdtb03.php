<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCCDTb03;
use Illuminate\Contracts\View\View;

/**
 * Thực hiện đầu tư (GLRptBCTCCDTb03, menu 02.55.03).
 *
 * Giao diện SimbaERP (ảnh `glrptbctccdtb03-thuc-hien-dau-tu-loc.webp`):
 *   Mẫu báo cáo `1. Thực hiện đầu tư` | Tiêu đề `THỰC HIỆN ĐẦU TƯ`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
 *   | **Tài khoản `241`** | **Bậc tài khoản `6`**
 *
 * SP `asGLRptBCTCCDTb03` (5 tham số) — `@pTk` default `241211`, `@pBac int = 6`.
 * Kỳ 2026-01 cty 001 với default ảnh (`pTk='241'`, `pBac='6'`): **1 dòng / 13 cột**.
 * Trước đây component để `null` → 0 dòng.
 */
class Glrptbctccdtb03 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Tài khoản — mặc định 241 theo ảnh SimbaERP. */
    public string $pTk = '241';

    /** Bậc tài khoản — mặc định 6 theo ảnh (SP default 6). */
    public string $pBac = '6';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'THỰC HIỆN ĐẦU TƯ';

    protected function spClass(): string
    {
        return AsGLRptBCTCCDTb03::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pTk' => trim($this->pTk),
            'pBac' => (int) $this->pBac,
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
        return view('catalog::gl.rpt.glrptbctccdtb03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
