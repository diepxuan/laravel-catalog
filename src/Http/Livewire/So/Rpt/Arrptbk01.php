<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsARRptBK01;
use Illuminate\Contracts\View\View;

/**
 * Bảng kê hoá đơn phải thu (ARRptBK01, menu 06.20.02).
 *
 * Giao diện SimbaERP (ảnh `arrptbk01-bang-ke-hoa-don-phai-thu-loc.webp`):
 *   Mẫu báo cáo `1. Bảng kê hoá đơn phải thu`
 *   | Tiêu đề `BẢNG KÊ HOÁ ĐƠN PHẢI THU`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | Chứng từ số → đến số | Mã khách hàng
 *   | P.Loại KH1 | P.Loại KH2 | P.Loại KH3
 *   | Mã vật tư | Nhóm vật tư | Mã kho | Mã lô | Mã bộ phận | Mã hợp đồng
 *   | Mã phí | Mã SPCT | Mã NVKD | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26): filter bind `wire:model="pTk"` — property KHÔNG
 * tồn tại (SP `asARRptBK01` **không có** tham số `@pTk`).
 *
 * SP `asARRptBK01` (19 tham số): pMa_cty, pNgay1, pNgay2, pMa_kh, pMa_vt,
 * pMa_nhvt, pMa_kho, pMa_lo, pMa_bp, pMa_hd, pMa_phi, pMa_spct, pMa_nvkd,
 * pMa_nt, pSoct1, pSoct2, pMa_plkh1, pMa_plkh2, pMa_plkh3.
 * Kỳ 2026-12 cty 001: **604 dòng / 38 cột** (1s).
 */
class Arrptbk01 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pMa_kh = '';

    /** P.Loại KH1 (pMa_plkh1). */
    public string $pMa_plkh1 = '';

    /** P.Loại KH2 (pMa_plkh2). */
    public string $pMa_plkh2 = '';

    /** P.Loại KH3 (pMa_plkh3). */
    public string $pMa_plkh3 = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pMa_kho = '';

    public string $pMa_lo = '';

    public string $pMa_bp = '';

    public string $pMa_hd = '';

    public string $pMa_phi = '';

    public string $pMa_spct = '';

    public string $pMa_nvkd = '';

    public string $pMa_nt = '';

    public string $pSoct1 = '';

    public string $pSoct2 = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG KÊ HOÁ ĐƠN PHẢI THU';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsARRptBK01::class;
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
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_lo' => trim($this->pMa_lo),
            'pMa_bp' => trim($this->pMa_bp),
            'pMa_hd' => trim($this->pMa_hd),
            'pMa_phi' => trim($this->pMa_phi),
            'pMa_spct' => trim($this->pMa_spct),
            'pMa_nvkd' => trim($this->pMa_nvkd),
            'pMa_nt' => trim($this->pMa_nt),
            'pSoct1' => trim($this->pSoct1),
            'pSoct2' => trim($this->pSoct2),
            'pMa_plkh1' => trim($this->pMa_plkh1),
            'pMa_plkh2' => trim($this->pMa_plkh2),
            'pMa_plkh3' => trim($this->pMa_plkh3),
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

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_nt = '';
        }
    }

    /** Gioi han 300 dong — SP tra 604 dong qua lon cho snapshot. */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }

    public function render(): View
    {
        return view('catalog::so.rpt.arrptbk01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
