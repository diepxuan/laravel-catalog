<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCCDTf03B;
use Illuminate\Contracts\View\View;

/**
 * Quyết toán đầu tư theo dự án công trình (GLRptBCTCCDTf03B, menu 02.55.11).
 *
 * Form gốc `frmGLRptBCTCCDTf03B.cs` (decompiled):
 *   Mẫu báo cáo | Tiêu đề `QUYẾT TOÁN ĐẦU TƯ THEO DỰ ÁN CÔNG TRÌNH`
 *   | Kỳ báo cáo (từ ngày → đến ngày)
 *   | **Tk xây lắp `2411`** | **Tk thiết bị `2412`** | **Tk bồi thường `2413`**
 *   | **Tk QLDA `2414`** | **Tk tư vấn `2415`** | **Tk khác `2418`** | **Mã SPCT**
 *
 * Form gốc `LoadData()` — 10 tham số: CompanyID, `txtNgay1`, `txtNgay2`,
 * `txtTk_xaylap`, `txtTk_Thietbi`, `txtTk_boithuong`, `txtTk_QLDA`,
 * `txtTk_TuVan`, `txtTk_Khac`, `txtMa_SPCT`.
 * 6 ô TK lấy `MyMenuInfo.par1..par6` — menu **02.55.11** par1..6 =
 * **2411, 2412, 2413, 2414, 2415, 2418** (xác nhận `sysMenu`).
 *
 * SP `asGLRptBCTCCDTf03B` (10 tham số) — wrapper + component khớp.
 * Kỳ 2026-01: cty 001 = **0 dòng**; cty 002 = **3 dòng / 28 cột**.
 * Trước đây component để `null` hết → 0 dòng.
 */
class Glrptbctccdtf03b extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Tk xây lắp — par1 = 2411. */
    public string $pTk_xl = '2411';

    /** Tk thiết bị — par2 = 2412. */
    public string $pTk_tb = '2412';

    /** Tk bồi thường — par3 = 2413. */
    public string $pTk_bt = '2413';

    /** Tk QLDA — par4 = 2414. */
    public string $pTk_ql = '2414';

    /** Tk tư vấn — par5 = 2415. */
    public string $pTk_tv = '2415';

    /** Tk khác — par6 = 2418. */
    public string $pTk_khac = '2418';

    public string $pMa_spct = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo form gốc. */
    public string $pTieu_de = 'QUYẾT TOÁN ĐẦU TƯ THEO DỰ ÁN CÔNG TRÌNH';

    protected function spClass(): string
    {
        return AsGLRptBCTCCDTf03B::class;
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
            'pTk_xl' => trim($this->pTk_xl),
            'pTk_tb' => trim($this->pTk_tb),
            'pTk_bt' => trim($this->pTk_bt),
            'pTk_ql' => trim($this->pTk_ql),
            'pTk_tv' => trim($this->pTk_tv),
            'pTk_khac' => trim($this->pTk_khac),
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

        $this->pNgay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbctccdtf03b', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
