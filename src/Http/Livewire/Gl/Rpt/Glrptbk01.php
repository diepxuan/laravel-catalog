<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBK01;
use Illuminate\Contracts\View\View;

/**
 * Bảng kê chứng từ (GLRptBK01, menu 02.20.02 + 5 menu alias).
 *
 * Giao diện SimbaERP (ảnh `glrptbk01-bang-ke-chung-tu-loc.webp` + form gốc
 * `frmGlRptBk01.cs`):
 *   Mẫu báo cáo `1. Bảng kê chứng từ` | Tiêu đề `BẢNG KÊ CHỨNG TỪ`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026) | **Nhóm theo** (8 lựa chọn)
 *   | **Chứng từ số → đến số** | **Tài khoản `331`** | **Nợ có** (`0 - Tất cả`
 *   / `1 - Nợ` / `2 - Có`) | Tài khoản đ/ư | Mã khách hàng | Mã lô | Mã bộ phận
 *   | Mã phí | Mã hợp đồng | Mã SPCT | Mã Ct | Diễn giải | Mã ngoại tệ
 *   + radio VND/Ngoại tệ.
 *
 * 🔑 `@pNo_co NVARCHAR(1)`: `0`/`''` Tất cả · `1` Nợ · `2` Có
 *   (SP `case when @pNo_co='1' then ps_no when @pNo_co='2' then ps_co else 1 end`).
 *   Form gốc `cboNo_Co` 3 lựa chọn `"0 - Tất cả"`, `"1 - Nợ"`, `"2 - Có"`,
 *   gửi `cboNo_Co.Text.Substring(0,1)`.
 *
 * 🔑 `@ptk` mặc định `331` theo ảnh (SP default `153`; form gốc `txtTk`).
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - tất cả 18 property `?string = null` → `string = ''`.
 *   - `pNo_co` phải là **`'0'`/`'1'`/`'2'`** (combo `<option value="0">`).
 *   - `ptk` mặc định `331` (ảnh); `ptk=''` → **1375 dòng**, `'331'` → **23 dòng**.
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer / combo Nhóm theo + Nợ có.
 *   - `pma_ku` (Mã khế ước) form gốc **Visible = false** → giữ ẩn.
 *   - A4: `pNo_co='1'` → 13 dòng (cty 001, kỳ 12/2026).
 */
class Glrptbk01 extends AbstractReport
{
    public string $pngay_ct1 = '';

    public string $pngay_ct2 = '';

    public string $pso_ct1 = '';

    public string $pso_ct2 = '';

    /** Tài khoản — mặc định 331 theo ảnh. */
    public string $ptk = '331';

    /** Nợ có: '0' Tất cả | '1' Nợ | '2' Có (form gốc cboNo_Co). */
    public string $pNo_co = '0';

    public string $ptk_du = '';

    public string $pma_kh = '';

    public string $pMa_Nhkh = '';

    public string $pma_bp = '';

    public string $pma_phi = '';

    public string $pma_hd = '';

    public string $pma_ku = '';

    public string $pma_spct = '';

    public string $pma_lo = '';

    public string $pma_ct = '';

    public string $pdien_giai = '';

    public string $pma_nt = '';

    /**
     * Nhóm theo — form gốc `cboNhom_Theo` 8 lựa chọn ("" | MA_KH | TK | TK_DU |
     * MA_BP | MA_HD | MA_PHI | MA_SPCT). ⚠️ SP `asGLRptBK01` chỉ có **19 tham số**
     * và **KHÔNG có tham số nhóm** → UI-only, không truyền.
     */
    public string $pGroupType = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG KÊ CHỨNG TỪ';

    protected function spClass(): string
    {
        return AsGLRptBK01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pngay_ct1' => $this->pngay_ct1,
            'pngay_ct2' => $this->pngay_ct2,
            'pso_ct1' => $this->pso_ct1,
            'pso_ct2' => $this->pso_ct2,
            'ptk' => $this->ptk,
            'pNo_co' => $this->pNo_co,
            'ptk_du' => $this->ptk_du,
            'pma_kh' => $this->pma_kh,
            'pMa_Nhkh' => $this->pMa_Nhkh,
            'pma_bp' => $this->pma_bp,
            'pma_phi' => $this->pma_phi,
            'pma_hd' => $this->pma_hd,
            'pma_ku' => $this->pma_ku,
            'pma_spct' => $this->pma_spct,
            'pma_lo' => $this->pma_lo,
            'pma_ct' => $this->pma_ct,
            'pdien_giai' => $this->pdien_giai,
            'pma_nt' => $this->pma_nt,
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

        $this->pngay_ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pngay_ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    /**
     * SP tra 1375 dong (ptk='') -> gioi han 300 dong cho UI.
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
        return view('catalog::gl.rpt.glrptbk01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
