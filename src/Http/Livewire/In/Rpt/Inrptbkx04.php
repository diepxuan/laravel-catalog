<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptBKX04;
use Illuminate\Contracts\View\View;

/**
 * Bảng kê phiếu xuất (INRptBKX04, menu 14.20.20 + alias 18.20.20 / 20.30.14).
 *
 * Giao diện SimbaERP (ảnh `inrptbkx04-bang-ke-phieu-xuat-loc.webp`) — 21 field:
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo (tháng + dải ngày)
 *   | Loại phiếu xuất | Loại giao dịch | Nhóm theo | C/từ từ số - đến số
 *   | Mã kho xuất | Mã vật tư | Mã nhóm vật tư | Tài khoản vật tư | Tài khoản ĐỨ
 *   | Mã khách hàng | Mã hợp đồng | S/P công trình | Mã bộ phận | Mã phí | Mã lô
 *   | Theo ĐVT | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * SP `asINRptBKX04` (21 tham số). Kỳ 2026-11 cty 001: **4.566 dòng** (~22-27s).
 */
class Inrptbkx04 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pGroupType = '';

    public string $pSoct1 = '';

    public string $pSoct2 = '';

    public string $pMa_kh = '';

    public string $pMa_Hd = '';

    public string $pMa_kho = '';

    public string $pMa_spct = '';

    public string $pMa_bp = '';

    public string $pLoai_px = '';

    public string $pLoai_gd = '';

    public string $pMa_Nt = '';

    public string $pMa_vt = '';

    public string $PMa_nhvt = '';

    public string $ptk_vt = '';

    public string $pTk_Du = '';

    public string $pMa_lo = '';

    public string $pMa_phi = '';

    public string $pDVT = '';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG KÊ PHIẾU XUẤT KHO';

    /** Mẫu báo cáo (sysReportInfo.ma_mau = '02' ở menu 14.20.20). */
    public string $pMau = '02';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsINRptBKX04::class;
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
            'pGroupType' => $this->pGroupType,
            'pSoct1' => $this->pSoct1,
            'pSoct2' => $this->pSoct2,
            'pMa_kh' => $this->pMa_kh,
            'pMa_Hd' => $this->pMa_Hd,
            'pMa_kho' => $this->pMa_kho,
            'pMa_spct' => $this->pMa_spct,
            'pMa_bp' => $this->pMa_bp,
            'pLoai_px' => $this->pLoai_px,
            'pLoai_gd' => $this->pLoai_gd,
            'pMa_Nt' => $this->pMa_Nt,
            'pMa_vt' => $this->pMa_vt,
            'PMa_nhvt' => $this->PMa_nhvt,
            'ptk_vt' => $this->ptk_vt,
            'pTk_Du' => $this->pTk_Du,
            'pMa_lo' => $this->pMa_lo,
            'pMa_phi' => $this->pMa_phi,
            'pDVT' => $this->pDVT,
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
            $this->pMa_Nt = '';
        }
    }

    /**
     * Gioi han 300 dong hien thi — SP tra 4.566 dong (~22-27s) qua lon cho
     * Livewire snapshot.
     */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }

    public function render(): View
    {
        return view('catalog::in.rpt.inrptbkx04', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
