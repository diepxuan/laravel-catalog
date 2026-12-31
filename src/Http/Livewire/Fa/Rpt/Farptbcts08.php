<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS08;
use Illuminate\Contracts\View\View;

/**
 * Tình hình tài sản cố định 08 (FARptBCTS08, menu 20.20.31).
 *
 * FA module **chưa có ảnh** → đối chiếu **form gốc** `frmFARptBCTS08.cs`:
 *   **Báo cáo** (mẫu báo cáo) | Tiêu đề | Kỳ báo cáo (từ ngày → đến ngày)
 *   | **Mã tài sản** | **Mã nhóm tài sản** | **Mã bộ phận sử dụng**
 *   | radio VND/Ngoại tệ
 *
 * Form gốc `LoadData()` — 6 tham số: CompanyID, `txtNgay1`, `txtNgay2`,
 * `txtMa_ts`, `txtMa_nhts`, `txtMa_bpsd`.
 *
 * SP `asFARptBCTS08` có 7 tham số: 6 input + `@pRet INT = 0 OUTPUT`
 * (OUTPUT — có default nên wrapper 6 tham số là đủ; `pRet` chỉ trả mã lỗi).
 *
 * Kỳ 2026: cty 001 = **0 dòng** (không có TSCĐ); cty 002 = **1 dòng / 15 cột**.
 * Trước đây filter bind 5 label thô (`pNgay1`, `pNgay2`, `pMa_bpsd`,
 * `pMa_tscd`, `pMa_nhts`) và component để `null` hết.
 */
class Farptbcts08 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Mã tài sản (txtMa_ts; SP param `pMa_tscd`). */
    public string $pMa_tscd = '';

    /** Mã nhóm tài sản. */
    public string $pMa_nhts = '';

    /** Mã bộ phận sử dụng. */
    public string $pMa_bpsd = '';

    /** Mẫu báo cáo (form gốc label "Báo cáo"). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'TÌNH HÌNH TÀI SẢN CỐ ĐỊNH';

    /** Radio chọn loại tiền (form gốc optVND/optNt — chỉ UI). */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsFARptBCTS08::class;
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
            'pMa_nhts' => trim($this->pMa_nhts),
            'pMa_bpsd' => trim($this->pMa_bpsd),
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
        return view('catalog::fa.rpt.farptbcts08', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
