<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCCDTf03D;
use Illuminate\Contracts\View\View;

/**
 * Chi phí bán quản lý dự án (GLRptBCTCCDTf03D, menu 02.55.09).
 *
 * Giao diện SimbaERP (ảnh `glrptbctccdtf03d-chi-phi-ban-quan-ly-du-an-loc.webp`
 * + form gốc `frmGLRptBCTCCDTF03D.cs`):
 *   Mẫu báo cáo `1. Chi phí bán quản lý dự án`
 *   | Tiêu đề `CHI PHÍ BÁN QUẢN LÝ DỰ ÁN`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
 *   | **Tài khoản `241`** (`MyMenuInfo.par1`)
 *
 * SP `asGLRptBCTCCDTf03D` (4 tham số): `@pMa_cty, @pNgay1, @pNgay2, @pTk` —
 * khớp wrapper + component.
 * Kỳ 2026 cty 001: **75 dòng / 9 cột**; cty 002: 45 dòng.
 * Trước đây 3 label thô (`pNgay1`, `pNgay2`, `pTk`), chưa timer.
 */
class Glrptbctccdtf03d extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Tài khoản — mặc định 241 theo ảnh (`MyMenuInfo.par1`). */
    public string $pTk = '241';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'CHI PHÍ BÁN QUẢN LÝ DỰ ÁN';

    protected function spClass(): string
    {
        return AsGLRptBCTCCDTf03D::class;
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
        return view('catalog::gl.rpt.glrptbctccdtf03d', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
