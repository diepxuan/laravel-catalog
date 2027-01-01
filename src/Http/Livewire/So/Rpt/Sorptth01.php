<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptTH01;
use Illuminate\Contracts\View\View;

/**
 * SORptTH01 — 34 tham so.
 *
 * 🔑 BUG ĐÃ SỬA (2026-12-26) — payload gửi **2 key trùng tên khác HOA/thường**:
 *   - `pMa_NT` (đúng tham số SP `@pMa_NT`) VÀ `pMa_nt` (chỉ khác hoa/thường)
 *   - SQL Server **case-insensitive** → `@pMa_nt = NULL` ghi đè `@pMa_NT` →
 *     SP trả **0 dòng** dù kỳ có dữ liệu (test 145 dòng khi bỏ `pMa_nt`).
 *   - `pSysMsg1`, `ParamDefines` KHÔNG phải tham số SP (nội bộ SP) → đã bỏ.
 *
 * Giao diện theo ảnh `sorptth01-tong-hop-ban-hang-loc.webp`:
 *   Mẫu báo cáo | Tiêu đề `TỔNG HỢP HÓA ĐƠN BÁN HÀNG` | Kỳ báo cáo (tháng 12)
 *   | Loại phiếu (`Hoá đơn bán hàng`) | Mã khách hàng | P.Loại KH1/2/3
 *   | Mã hợp đồng | Nhóm hợp đồng | Mã vật tư | Mã nhóm vật tư | Mã bộ phận
 *   | Mã NVKD | Hình thức TT | Mã kho | Mã lô | Mã SPCT | Mã ngoại tệ
 *   + radio VND/Ngoại tệ.
 */
class Sorptth01 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    public string $pMa_plvt1 = '';

    public string $pMa_plvt2 = '';

    public string $pMa_plvt3 = '';

    public string $pMa_hd = '';

    public string $pMa_nhhd = '';

    public string $pMa_kho = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pHang_ban = '';

    public string $pkhuyen_mai = '';

    public string $pTra_ck = '';

    public string $pTra_lai = '';

    public string $pMa_NT = '';

    public string $pMa_ct = '';

    public string $pTrang_thai = '';

    public string $pMa_lo = '';

    public string $pMa_vitri = '';

    public string $pMa_httt = '';

    public string $pMa_TT = '';

    public string $pMa_bp = '';

    public string $pMa_nvkd = '';

    public string $pMa_spct = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'TỔNG HỢP HÓA ĐƠN BÁN HÀNG';


    protected function spClass(): string
    {
        return AsSORptTH01::class;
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
            'pMa_kh' => $this->pMa_kh,
            'pMa_nhkh' => $this->pMa_nhkh,
            'pMa_plkh1' => $this->pMa_plkh1,
            'pMa_plkh2' => $this->pMa_plkh2,
            'pMa_plkh3' => $this->pMa_plkh3,
            'pMa_plvt1' => $this->pMa_plvt1,
            'pMa_plvt2' => $this->pMa_plvt2,
            'pMa_plvt3' => $this->pMa_plvt3,
            'pMa_hd' => $this->pMa_hd,
            'pMa_nhhd' => $this->pMa_nhhd,
            'pMa_kho' => $this->pMa_kho,
            'pMa_vt' => $this->pMa_vt,
            'pMa_nhvt' => $this->pMa_nhvt,
            'pHang_ban' => $this->pHang_ban,
            'pkhuyen_mai' => $this->pkhuyen_mai,
            'pTra_ck' => $this->pTra_ck,
            'pTra_lai' => $this->pTra_lai,
            'pMa_NT' => $this->pMa_NT,
            'pMa_ct' => $this->pMa_ct,
            'pTrang_thai' => $this->pTrang_thai,
            'pMa_lo' => $this->pMa_lo,
            'pMa_vitri' => $this->pMa_vitri,
            'pMa_httt' => $this->pMa_httt,
            'pMa_TT' => $this->pMa_TT,
            'pMa_bp' => $this->pMa_bp,
            'pMa_nvkd' => $this->pMa_nvkd,
            'pMa_spct' => $this->pMa_spct,
            'pMa_Cty' => (string) \CatalogService::company()->id,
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
        return view('catalog::so.rpt.sorptth01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
