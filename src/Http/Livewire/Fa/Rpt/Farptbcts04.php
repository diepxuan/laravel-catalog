<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS04;
use Illuminate\Contracts\View\View;

/**
 * Biến động tài sản cố định (FARptBCTS04, menu 20.20.26).
 *
 * FA module **chưa có ảnh** trong simba-docs → đối chiếu **form gốc**
 * `frmFARptBCTS04.cs` (decompiled):
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo (từ ngày → đến ngày)
 *   | **Nhóm cấp 1** (`cboNhom_cap1`) | **Nhóm cấp 2** | **Nhóm cấp 3**
 *   | Mã TS | Mã nhóm TS1/2/3 | Mã BPSD | Mã phí | Mã SPCT
 *   | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * Form gốc `LoadData()` — 13 tham số:
 *   CompanyID, txtNgay1, txtNgay2, txtMa_ts, txtMa_Nhts1/2/3, txtMa_BPSD,
 *   txtMa_Phi, txtMa_SPCT, cap1, cap2, cap3
 *
 * 🔑 BUG ĐÃ SỬA (2026-12-26): filter bind **3 property không tồn tại** `pGroup1`,
 * `pGroup2`, `pGroup3` (component cũ chỉ có 12 property, thiếu 3) → 3 ô nhập
 * **vô dụng** (bug im lặng). Thêm 3 property với **giá trị nhóm** theo form gốc:
 * combo `cboNhom_cap1/2/3` (7 lựa chọn: `""`, `Ma_bpsd`, `ma_phi`, `ma_spct`,
 * `ma_nhts1`, `ma_nhts2`, `ma_nhts3`) — SP `asFARptBCTS04` nhận `@pGroup1..3`
 * `NVARCHAR(50)` và `CASE @pGroup1 WHEN 'Ma_bpsd' THEN ... WHEN 'ma_nhts3' THEN ...`.
 *
 * ⚠️ Dữ liệu: cty 001 = **0 dòng**; cty 002 = **2 dòng** (ngày đk 2020 → 2026).
 */
class Farptbcts04 extends AbstractReport
{
    public string $pNgay_dk = '';

    public string $pNgay_ck = '';

    public string $pMa_ts = '';

    public string $pMa_Nhts1 = '';

    public string $pMa_Nhts2 = '';

    public string $pMa_Nhts3 = '';

    public string $pMa_bpsd = '';

    public string $pMa_phi = '';

    public string $pMa_spct = '';

    /** Nhóm cấp 1 — key theo form gốc (Ma_bpsd|ma_phi|ma_spct|ma_nhts1/2/3). */
    public string $pGroup1 = '';

    /** Nhóm cấp 2. */
    public string $pGroup2 = '';

    /** Nhóm cấp 3. */
    public string $pGroup3 = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BIẾN ĐỘNG TÀI SẢN CỐ ĐỊNH';

    /** Radio chọn loại tiền (form gốc optVND/optNt — chỉ UI). */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsFARptBCTS04::class;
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
            'pMa_ts' => trim($this->pMa_ts),
            'pMa_Nhts1' => trim($this->pMa_Nhts1),
            'pMa_Nhts2' => trim($this->pMa_Nhts2),
            'pMa_Nhts3' => trim($this->pMa_Nhts3),
            'pMa_bpsd' => trim($this->pMa_bpsd),
            'pMa_phi' => trim($this->pMa_phi),
            'pMa_spct' => trim($this->pMa_spct),
            'pGroup1' => trim($this->pGroup1),
            'pGroup2' => trim($this->pGroup2),
            'pGroup3' => trim($this->pGroup3),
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
        return view('catalog::fa.rpt.farptbcts04', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
