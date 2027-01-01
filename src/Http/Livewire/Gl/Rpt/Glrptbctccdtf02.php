<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCCDTf02;
use Illuminate\Contracts\View\View;

/**
 * Chi tiết nguồn vốn đầu tư (GLRptBCTCCDTf02, menu 02.55.02).
 *
 * Giao diện SimbaERP (ảnh `glrptbctccdtf02-chi-tiet-nguon-von-dau-tu-loc.webp`
 * + form gốc `frmGLRptBCTCCDTF02.cs`):
 *   Mẫu báo cáo `1. Chi tiết nguồn vốn đầu tư`
 *   | Tiêu đề `CHI TIẾT NGUỒN VỐN ĐẦU TƯ`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
 *   | **Tài khoản `441`** | **Mã SPCT**
 *
 * Form gốc `LoadData()` — 5 tham số: CompanyID, `txtNgay1`, `txtNgay2`, `txtTk`,
 * `txtMa_SPCT` + `txtTk.Text = MyMenuInfo.par1` (mặc định 441 theo ảnh).
 *
 * ⚠️ 0 dòng: SP đọc `glct` (812.042) + **`colk` (0 dòng)** và
 * **`afdudautkspct`** (bảng **không tồn tại**) → báo cáo luôn 0 dòng
 * (không phải bug code).
 */
class Glrptbctccdtf02 extends AbstractReport
{
    public string $Ngay_ct1 = '';

    public string $Ngay_ct2 = '';

    /** Tài khoản — mặc định 441 theo ảnh (`MyMenuInfo.par1`). */
    public string $pTk = '441';

    public string $pMa_spct = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'CHI TIẾT NGUỒN VỐN ĐẦU TƯ';

    protected function spClass(): string
    {
        return AsGLRptBCTCCDTf02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'Ngay_ct1' => $this->Ngay_ct1,
            'Ngay_ct2' => $this->Ngay_ct2,
            'pTk' => trim($this->pTk),
            'pMa_spct' => trim($this->pMa_spct),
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

        $this->Ngay_ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->Ngay_ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbctccdtf02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
