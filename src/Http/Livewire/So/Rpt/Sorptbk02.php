<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptBK02;
use Illuminate\Contracts\View\View;

/**
 * Bảng kê bán hàng nhóm theo chỉ tiêu (SORptBK02, menu 06.20.05).
 *
 * Giao diện SimbaERP (ảnh `sorptbk02-bang-ke-ban-hang-nhom-chi-tieu-loc.webp`
 * + form gốc `frmSORptBK02.cs`):
 *   Mẫu báo cáo `1. Bảng kê hóa đơn bán hàng nhóm theo chỉ tiêu`
 *   | Tiêu đề `BẢNG KÊ HÓA ĐƠN DỊCH VỤ NHÓM THEO CHỈ TIÊU`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | Ctừ từ số / đến số | **Nhóm theo** (combo 10 lựa chọn) | **Loại phiếu**
 *   | Mã khách hàng | P.loại KH1/2/3 | Mã hợp đồng | Nhóm hợp đồng | Mã vật tư
 *   | Mã nhóm vật tư | Mã bộ phận | Mã NVKD | Hình thức TT | Mã kho | Mã lô
 *   | Mã SPCT | Mã ngoại tệ | radio VND/Ngoại tệ
 *
 * SP `asSORptBK02` (29 input): `@pMa_cty, @pNgay1, @pNgay2, @pMa_ct, @pTrang_thai,
 * @pMa_kh, @pMa_nhkh, @pMa_vt, @pMa_nhvt, @pMa_kho, @pMa_vitri, @pMa_lo,
 * @pMa_httt, @pMa_TT, @pMa_bp, @pMa_nvkd, @pMa_spct, @pMa_nt, @pMa_hd, @pMa_nhhd,
 * @pSoct1, @pSoct2, @pMa_plkh1, @pMa_plkh2, @pMa_plkh3, @pMa_plvt1, @pMa_plvt2,
 * @pMa_plvt3, @pGroupType` (29).
 *
 * 🔑 `@pGroupType NVARCHAR(128) = 'MA_KH'` — **10 lựa chọn** (form gốc `cboNhom_theo`):
 *   `MA_KH` (Khách hàng) · `MA_BP` (Bộ phận) · `MA_HD` (Hợp đồng) ·
 *   `MA_HTTT` (Hình thức thanh toán) · `MA_NVKD` (Nhân viên kinh doanh) ·
 *   `MA_SPCT` (Sản phẩm công trình) · `MA_VT` (Vật tư) · `MA_KHO` (Kho) ·
 *   `MA_LO` (Lô) · `STT_REC` (Chứng từ).
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - `procedurePayload()` gửi **`ParamDefines`** — **KHÔNG phải tham số SP**
 *   - `pGroupType` để `null` (SP default `'MA_KH'`); filter bind **text** —
 *     nay combo 10 lựa chọn + mặc định `'MA_KH'`
 *   - Thiếu Mẫu báo cáo / Tiêu đề / timer
 *   - SP trả **563 dòng** (MA_KH, kỳ 2026-12) → cần cap 300 dòng (như các PR khác)
 */

class Sorptbk02 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pMa_ct = '';

    public string $pTrang_thai = '';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pMa_kho = '';

    public string $pMa_vitri = '';

    public string $pMa_lo = '';

    public string $pMa_httt = '';

    public string $pMa_TT = '';

    public string $pMa_bp = '';

    public string $pMa_nvkd = '';

    public string $pMa_spct = '';

    public string $pMa_nt = '';

    public string $pMa_hd = '';

    public string $pMa_nhhd = '';

    public string $pSoct1 = '';

    public string $pSoct2 = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    public string $pMa_plvt1 = '';

    public string $pMa_plvt2 = '';

    public string $pMa_plvt3 = '';

    /** Nhóm theo: MA_KH|MA_BP|MA_HD|MA_HTTT|MA_NVKD|MA_SPCT|MA_VT|MA_KHO|MA_LO|STT_REC. */
    public string $pGroupType = 'MA_KH';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG KÊ HÓA ĐƠN DỊCH VỤ NHÓM THEO CHỈ TIÊU';


    protected function spClass(): string
    {
        return AsSORptBK02::class;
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
            'pMa_ct' => $this->pMa_ct,
            'pTrang_thai' => $this->pTrang_thai,
            'pMa_kh' => $this->pMa_kh,
            'pMa_nhkh' => $this->pMa_nhkh,
            'pMa_vt' => $this->pMa_vt,
            'pMa_nhvt' => $this->pMa_nhvt,
            'pMa_kho' => $this->pMa_kho,
            'pMa_vitri' => $this->pMa_vitri,
            'pMa_lo' => $this->pMa_lo,
            'pMa_httt' => $this->pMa_httt,
            'pMa_TT' => $this->pMa_TT,
            'pMa_bp' => $this->pMa_bp,
            'pMa_nvkd' => $this->pMa_nvkd,
            'pMa_spct' => $this->pMa_spct,
            'pMa_nt' => $this->pMa_nt,
            'pMa_hd' => $this->pMa_hd,
            'pMa_nhhd' => $this->pMa_nhhd,
            'pSoct1' => $this->pSoct1,
            'pSoct2' => $this->pSoct2,
            'pMa_plkh1' => $this->pMa_plkh1,
            'pMa_plkh2' => $this->pMa_plkh2,
            'pMa_plkh3' => $this->pMa_plkh3,
            'pMa_plvt1' => $this->pMa_plvt1,
            'pMa_plvt2' => $this->pMa_plvt2,
            'pMa_plvt3' => $this->pMa_plvt3,
            'pGroupType' => $this->pGroupType,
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

    /**
     * SP tra 563 dong (MA_KH, ky 2026-12) -> gioi han 300 dong cho UI.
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
        return view('catalog::so.rpt.sorptbk02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
