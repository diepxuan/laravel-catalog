<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsPORptBK01;
use Illuminate\Contracts\View\View;

/**
 * Bảng kê mua hàng (PORptBK01, menu 10.20.02 / 35 / 38 / 41 / 44).
 *
 * Giao diện SimbaERP (ảnh `porptbk01-bang-ke-mua-hang.webp` + form gốc
 * `frmPORptBK01.cs`):
 *   Mẫu báo cáo `1. Bảng kê hóa đơn mua hàng trong nước`
 *   | Tiêu đề `BẢNG KÊ HÓA ĐƠN MUA HÀNG TRONG NƯỚC`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026) | **Chứng từ số → Đến số**
 *   | **Loại phiếu** (`Hoá đơn mua hàng trong nước` = PO3)
 *   | **Mã NCC** | **P loại NCC1/2/3** | **Mã hợp đồng** | **Nhóm hợp đồng**
 *   | **Hình thức TT** | **Mã kho** | **Mã lô** | **Mã phí** | **Mã SPCT**
 *   | **Mã vật tư** | **Mã nhóm vật tư** | **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - nhiều property `?string = null` → SP trả **0 dòng**; `''` → **232 dòng / 40 cột**
 *     (PO3, kỳ 01/2026)
 *   - thiếu Mẫu báo cáo / Tiêu đề
 *   - 5 alias `?string $pMa_ct` → `string` (tránh PHP fatal 500)
 *   - 18 label thô → nhãn tiếng Việt theo ảnh
 *
 * SP `asPORptBK01` — **29 tham số** (khớp payload 29): `@pMa_cty, @pNgay1, @pNgay2,
 * @pTrang_thai, @pSoct1, @pSoct2, @pMa_kh, @pMa_nhkh, @pMa_vt, @pMa_nhvt,
 * @pMa_kho, @pMa_vitri, @pMa_nvkd, @pMa_nt, @pMa_hd, @pMa_plkh1, @pMa_plkh2,
 * @pMa_plkh3, @pMa_ct, @pMa_lo, @pMa_httt, @pMa_TT, @pMa_bp, @pMa_spct,
 * @pMa_plvt1, @pMa_plvt2, @pMa_plvt3, @pMa_nhhd, @pMa_Phi`.
 *
 * 5 menu cùng DLL, khác `sysReportInfo.par0` (loại phiếu):
 *   10.20.02 mau 04 par0=**PO3** · 05 par0=**PO7** · 06 par0=**PO6** · 07 par0=**PO4**
 *   · 08 par0=**PO5** → 5 alias `Porptbk01102002/35/38/41/44` đã set `pMa_ct`.
 *   Menu 10.20.35/38/41/44 = nhập khẩu / dịch vụ / chi phí / xuất trả NCC.
 */
class Porptbk01 extends AbstractReport
{

    /*
     * LUU Y QUAN TRONG ve gia tri mac dinh:
     *
     * SP asPORptBK01/02/03 dung SQL dong voi pattern:
     *   case @pX when '' then '' else ' AND col LIKE @pX + percent' end
     *
     * Trong SQL Server: NULL = '' -> UNKNOWN (khong phai TRUE) -> roi vao
     * nhanh else -> sinh dieu kien LIKE NULL -> loc sach 0 dong.
     *
     * Vi vay cac tham so sau BAT BUOC mac dinh '' (khong duoc null):
     *   pTrang_thai, pMa_nt, pMa_kho, pMa_lo, pMa_httt, pMa_bp,
     *   pMa_spct, pMa_Phi, pGroupType
     *
     * Cac tham so con lai (pMa_kh, pMa_vt, pMa_nhvt, pMa_hd, pMa_plkh1..3,
     * pMa_nhhd) an toan voi ca null va '' (SP dung LIKE tren cot khac).
     */
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pTrang_thai = '';

    public string $pSoct1 = '';

    public string $pSoct2 = '';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pMa_kho = '';

    public string $pMa_vitri = '';

    public string $pMa_nvkd = '';


    /**
     * Ma ngoai te mac dinh = VND.
     *
     * Bang chung tu Framework.dll (base class frmReport):
     *   optVND.Checked = true;   // dong 59828
     *   optVND.Text = "VND";
     *   optNt.Text = "Ngoai te";
     * Va sysReportInfo.hasNT='1' cho ca 3 menu -> nhom ngoai te phai hien.
     *
     * SP loc: AND p.ma_nt LIKE @pMa_nt + '%'
     *   '' -> tat ca ngoai te | 'VND' -> chi VND (dung mac dinh SimbaERP).
     */
    public string $pMa_nt = 'VND';

    public string $pMa_hd = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    /**
     * Loai phieu mac dinh — lay tu sysReportInfo.par0 cua mau isdefault=1.
     *
     * Menu 10.20.02 (BK01) va 10.20.05 (BK02): mau 04 isdefault=1, par0='PO3'
     * -> tu dong chon "Hoa don mua hang trong nuoc".
     * Menu 10.20.20 (BK03): par0='' -> giu null (Tat ca).
     */
    public string $pMa_ct = 'PO3';

    public string $pMa_lo = '';

    public string $pMa_httt = '';

    public string $pMa_TT = '';

    public string $pMa_bp = '';

    public string $pMa_spct = '';

    public string $pMa_plvt1 = '';

    public string $pMa_plvt2 = '';

    public string $pMa_plvt3 = '';

    public string $pMa_nhhd = '';

    public string $pMa_Phi = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG KÊ HÓA ĐƠN MUA HÀNG TRONG NƯỚC';

    protected function spClass(): string
    {
        return AsPORptBK01::class;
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
            'pTrang_thai' => $this->pTrang_thai,
            'pSoct1' => $this->pSoct1,
            'pSoct2' => $this->pSoct2,
            'pMa_kh' => $this->pMa_kh,
            'pMa_nhkh' => $this->pMa_nhkh,
            'pMa_vt' => $this->pMa_vt,
            'pMa_nhvt' => $this->pMa_nhvt,
            'pMa_kho' => $this->pMa_kho,
            'pMa_vitri' => $this->pMa_vitri,
            'pMa_nvkd' => $this->pMa_nvkd,
            'pMa_nt' => $this->pMa_nt,
            'pMa_hd' => $this->pMa_hd,
            'pMa_plkh1' => $this->pMa_plkh1,
            'pMa_plkh2' => $this->pMa_plkh2,
            'pMa_plkh3' => $this->pMa_plkh3,
            'pMa_ct' => $this->pMa_ct,
            'pMa_lo' => $this->pMa_lo,
            'pMa_httt' => $this->pMa_httt,
            'pMa_TT' => $this->pMa_TT,
            'pMa_bp' => $this->pMa_bp,
            'pMa_spct' => $this->pMa_spct,
            'pMa_plvt1' => $this->pMa_plvt1,
            'pMa_plvt2' => $this->pMa_plvt2,
            'pMa_plvt3' => $this->pMa_plvt3,
            'pMa_nhhd' => $this->pMa_nhhd,
            'pMa_Phi' => $this->pMa_Phi,
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $this->syncTimer();
    }

    private function syncTimer(): void
    {
        $timer = \CatalogService::timer();

        $this->pNgay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    /**
     * SP asPORptBK01 tra 2 result set (da kiem chung tren DB that, ky 2025):
     *   RS1 = chi tiet (1.371 dong / 40 cot)
     *   RS2 = danh sach phieu (366 dong / 27 cot)
     *
     * => bang ke Master-Detail: bang tren = phieu, bang duoi = chi tiet phieu.
     */
    protected function usesDataSets(): bool
    {
        return true;
    }

    public function render(): View
    {
        return view('catalog::po.rpt.porptbk01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
