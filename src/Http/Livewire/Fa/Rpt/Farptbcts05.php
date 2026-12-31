<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS05;
use Illuminate\Contracts\View\View;

/**
 * Tình hình tài sản cố định 05 (FARptBCTS05, menu 20.20.05).
 *
 * FA module **chưa có ảnh** → đối chiếu **form gốc** `frmFARptBCTS05.cs`:
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo (từ ngày → đến ngày)
 *   | **Mã BPSD** (lookup `MA_BPSD`, MaxLength=8)
 *   | **Mã phí** (lookup `MA_PHI`, MaxLength=8)
 *   | **Mã SPCT** (lookup `MA_SPCT`, MaxLength=8)
 *   | radio VND/Ngoại tệ (form gốc `optVND.Visible = false` — ẩn)
 *
 * SP `asFARptBCTS05` (6 tham số): `@pMa_Cty, @pNgay_Dk, @pNgay_Ck, @pMa_bpsd,
 * @pMa_phi, @pMa_spct` — khớp wrapper + component (không thiếu/thừa).
 *
 * Trước đây filter bind 5 label thô (`pMa_spct`, `pMa_bpsd`, `pMa_phi`,
 * `pNgay_Dk`, `pNgay_Ck`) → nay đúng nhãn form gốc + Mẫu báo cáo / Tiêu đề /
 * kỳ báo cáo.
 */
class Farptbcts05 extends AbstractReport
{
    public string $pNgay_Dk = '';

    public string $pNgay_Ck = '';

    /** Mã BPSD (lookup MA_BPSD). */
    public string $pMa_bpsd = '';

    /** Mã phí (lookup MA_PHI). */
    public string $pMa_phi = '';

    /** Mã SPCT (lookup MA_SPCT). */
    public string $pMa_spct = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'TÌNH HÌNH TÀI SẢN CỐ ĐỊNH';

    /** Radio chọn loại tiền (form gốc ẩn — chỉ UI). */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsFARptBCTS05::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pNgay_Dk' => $this->pNgay_Dk,
            'pNgay_Ck' => $this->pNgay_Ck,
            'pMa_bpsd' => trim($this->pMa_bpsd),
            'pMa_phi' => trim($this->pMa_phi),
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

        $this->pNgay_Dk = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay_Ck = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::fa.rpt.farptbcts05', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
