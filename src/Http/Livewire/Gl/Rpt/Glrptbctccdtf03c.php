<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCCDTf03C;
use Illuminate\Contracts\View\View;

/**
 * Chi phí khác (GLRptBCTCCDTf03C, menu 02.55.17).
 *
 * Form gốc `frmGLRptBCTCCDTF03C.cs` (decompiled):
 *   Mẫu báo cáo | Tiêu đề `CHI PHÍ KHÁC` | Kỳ báo cáo (tháng + dải ngày)
 *   | **Tài khoản `241`** (`txtTk.Text = MyMenuInfo.par1`; menu 02.55.17 par1=241)
 *
 * SP `asGLRptBCTCCDTf03C` (4 tham số): `@pMa_cty, @pNgay1, @pNgay2, @pTk`.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - Filter cũ có **2 ô `pTk` trùng** (`wire:model="pTk"` 2 lần) → thừa
 *   - `procedurePayload()` có **`pMa_cty` trùng 2 lần** (key PHP bị ghi đè)
 *   - Thiếu Mẫu báo cáo/Tiêu đề/timer; `pTk` để `null`
 *
 * Kỳ 2026-01 cty 001: `pTk='241'` → **1 dòng / 9 cột**; `pTk=''` → **75 dòng**;
 * `pTk='441'` → 0. cty 002 `pTk=''` → 45 dòng.
 */
class Glrptbctccdtf03c extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Tài khoản — mặc định 241 theo `sysMenu.par1` (menu 02.55.17). */
    public string $pTk = '241';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'CHI PHÍ KHÁC';

    protected function spClass(): string
    {
        return AsGLRptBCTCCDTf03C::class;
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
        return view('catalog::gl.rpt.glrptbctccdtf03c', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
