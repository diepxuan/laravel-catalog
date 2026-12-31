<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS07;
use Illuminate\Contracts\View\View;

/**
 * Tình hình tài sản cố định 07 (FARptBCTS07, menu 20.20.08).
 *
 * FA module **chưa có ảnh** → đối chiếu **form gốc** `frmFARptBCTS07.cs`:
 *   Mẫu báo cáo | Tiêu đề | **Tại ngày** (`txtNgay`) | **Mã tài sản**
 *   | **Mã nhóm TS1/2/3** | **Mã BPSD** | **Mã phí** | **Mã SPCT**
 *   | **Nhóm cấp 1/2/3** (combo 7 lựa chọn) | radio VND/Ngoại tệ
 *
 * Form gốc `LoadData()` — 12 tham số: CompanyID, `txtNgay`, `txtMa_TS`,
 * `txtMa_nhts1/2/3`, `txtMa_Bp`, `txtMa_Phi`, `txtMa_Spct`, `cap1`, `cap2`, `cap3`.
 *
 * `cap1/2/3` từ 3 combo `cboNhom_cap1/2/3` — 7 lựa chọn:
 *   "" (Không nhóm) · Ma_bpsd (Bộ phận sử dụng) · ma_phi (Phí)
 *   · ma_spct (Sản phẩm công trình) · ma_nhts1/2/3 (Nhóm tài sản 1/2/3)
 *
 * SP `asFARptBCTS07` (12 tham số) — wrapper + component đã khớp (không thiếu).
 * Kỳ 2026-12: cty 001 = **1 dòng / 48 cột**; cty 002 = 2 dòng.
 */
class Farptbcts07 extends AbstractReport
{
    /** Tại ngày — mặc định cuối kỳ từ timer. */
    public string $pNgay_ck = '';

    public string $pMa_ts = '';

    public string $pMa_Nhts1 = '';

    public string $pMa_Nhts2 = '';

    public string $pMa_Nhts3 = '';

    public string $pMa_bpsd = '';

    public string $pMa_phi = '';

    public string $pMa_spct = '';

    /** Nhóm cấp 1 (""|Ma_bpsd|ma_phi|ma_spct|ma_nhts1/2/3). */
    public string $pGroup1 = '';

    /** Nhóm cấp 2. */
    public string $pGroup2 = '';

    /** Nhóm cấp 3. */
    public string $pGroup3 = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'TÌNH HÌNH TÀI SẢN CỐ ĐỊNH';

    /** Radio chọn loại tiền (chỉ UI). */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsFARptBCTS07::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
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
     * Dong bo "Tai ngay" tu bo chon ky (component.timer).
     */
    private function syncTimer(): void
    {
        $timer = \CatalogService::timer();

        $this->pNgay_ck = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::fa.rpt.farptbcts07', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
