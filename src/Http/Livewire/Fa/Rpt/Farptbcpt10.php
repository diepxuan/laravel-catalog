<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsFARptBCPT10;
use Illuminate\Contracts\View\View;

/**
 * Báo cáo phân tích TSCĐ/CCDC 10 (FARptBCPT10, menu 20.20.29).
 *
 * FA module **chưa có ảnh** → đối chiếu **form gốc** `frmFARptBCPT10.cs`:
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo (từ ngày → đến ngày)
 *   | **Mã BPSD** | **Mã công cụ** | **Mã phí** | **Mã SPCT**
 *   | **TK phân bổ** (`txtTK_PB`) | **TK chi phí** (`txtTK_CP`)
 *
 * Form gốc còn combo **"Theo nhóm"** (`cboTheo_nhom` — 3 lựa chọn: BP sử dụng,
 * Mã phí, Mã SPCT) nhưng **`Visible = false`** và KHÔNG gửi vào `LoadData()`.
 * Portal giữ ẩn (đúng form gốc).
 *
 * Form gốc `LoadData()` — 9 tham số: CompanyID, `txtNgay1`, `txtNgay2`,
 * `txtMa_BPSD`, `txtMa_cc`, `txtMa_phi`, `txtMa_spct`, `txtTK_PB`, `txtTK_CP`.
 *
 * SP `asFARptBCPT10` (9 tham số): `@pMa_Cty, @pNgay_dk, @pNgay_ck, @pMa_bpsd,
 * @pMa_cc, @pMa_phi, @pMa_spct, @pTk_PB, @PTk_CP`.
 * Kỳ 2026 cty 001/002: **1 dòng / 27 cột**.
 */
class Farptbcpt10 extends AbstractReport
{
    public string $pNgay_dk = '';

    public string $pNgay_ck = '';

    public string $pMa_bpsd = '';

    public string $pMa_cc = '';

    public string $pMa_phi = '';

    public string $pMa_spct = '';

    /** TK phân bổ — form gốc `txtTK_PB`. */
    public string $pTk_PB = '';

    /** TK chi phí — form gốc `txtTK_CP` (SP param `@PTk_CP`). */
    public string $PTk_CP = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BÁO CÁO PHÂN TÍCH TSCĐ VÀ CCDC';

    protected function spClass(): string
    {
        return AsFARptBCPT10::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pNgay_dk' => $this->pNgay_dk,
            'pNgay_ck' => $this->pNgay_ck,
            'pMa_bpsd' => trim($this->pMa_bpsd),
            'pMa_cc' => trim($this->pMa_cc),
            'pMa_phi' => trim($this->pMa_phi),
            'pMa_spct' => trim($this->pMa_spct),
            'pTk_PB' => trim($this->pTk_PB),
            'PTk_CP' => trim($this->PTk_CP),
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

        $this->pNgay_dk = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay_ck = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::fa.rpt.farptbcpt10', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
