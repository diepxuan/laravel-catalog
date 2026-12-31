<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS09;
use Illuminate\Contracts\View\View;

/**
 * Tình hình tài sản cố định / công cụ dụng cụ 09 (FARptBCTS09, menu 20.20.06).
 *
 * FA module **chưa có ảnh** → đối chiếu **form gốc** `frmFARptBCTS09.cs`:
 *   **Báo cáo** (mẫu báo cáo) | Tiêu đề | Kỳ báo cáo (từ ngày → đến ngày)
 *   | **Tài sản/công cụ** (`cboLoai`: Tất cả / Tài sản / Công cụ)
 *   | **Mã tài sản** | **Mã công cụ, dụng cụ** | **Mã bộ phận sử dụng**
 *
 * Form gốc `LoadData()` — 7 input: CompanyID, `txtNgay1`, `txtNgay2`, `txtMa_ts`,
 * `txtMa_cc`, `txtMa_bpsd`, `cboLoai.SelectedIndex`.
 *
 * SP `asFARptBCTS09` (8 tham số = 7 input + `@pRet INT = 0 OUTPUT`):
 *   `@pLoai TINYINT = 0`: **0 = Tất cả · 1 = Tài sản · 2 = Công cụ, dụng cụ**
 *   (SP `IF @pLoai=1` → TSCĐ; `ELSE IF @pLoai=2` → CCDC; = 0 → cả hai).
 *
 * Kỳ 2026 cty 001: `pLoai=0` → **2 dòng / 16 cột**; `pLoai=1`/`2` → 0.
 * cty 002 `pLoai=1` → 1 dòng.
 *
 * ⚠️ `@pLoai` là **TINYINT** — filter cũ bind text (`pLoai`), cần combo 3 giá trị.
 */
class Farptbcts09 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Mã tài sản (`txtMa_ts`). */
    public string $pMa_tscd = '';

    /** Mã công cụ, dụng cụ (`txtMa_cc`). */
    public string $pMa_cc = '';

    /** Mã bộ phận sử dụng. */
    public string $pMa_bpsd = '';

    /** Tài sản/công cụ: 0 = Tất cả, 1 = Tài sản, 2 = Công cụ. */
    public string $pLoai = '0';

    /** Mẫu báo cáo (form gốc label "Báo cáo"). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'TÌNH HÌNH TÀI SẢN CỐ ĐỊNH';

    protected function spClass(): string
    {
        return AsFARptBCTS09::class;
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
            'pMa_tscd' => trim($this->pMa_tscd),
            'pMa_cc' => trim($this->pMa_cc),
            'pMa_bpsd' => trim($this->pMa_bpsd),
            'pLoai' => (int) $this->pLoai,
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
        return view('catalog::fa.rpt.farptbcts09', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
