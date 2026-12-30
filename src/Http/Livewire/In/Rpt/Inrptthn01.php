<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptTHN01;
use Illuminate\Contracts\View\View;

/**
 * Tổng hợp hàng nhập (INRptTHN01) — menu 14.20.17.
 *
 * 27 tham số theo simba-docs/procedures/IN.
 * Route có suffix 142017 vì sysMenu có 3 menu active cùng DLL.
 */
/**
 * Tổng hợp hàng nhập kho (INRptTHN01, menu 14.20.01 / 16.20.11 mẫu 01 / 18.20.01).
 *
 * Giao diện SimbaERP (ảnh `inrptthn01-tong-hop-hang-nhap-loc.webp` + form gốc
 * `frmINRptTHN01.cs`):
 *   Mẫu báo cáo `1. Tổng hợp hàng nhập kho`
 *   | Tiêu đề `TỔNG HỢP HÀNG NHẬP KHO`
 *   | Kỳ báo cáo (tháng 11 + 01/11–30/11/2026)
 *   | **Loại phiếu nhập** (`Tất cả`) | **Chứng từ số → Đến số** | **Mã NCC**
 *   | Mã vật tư | **Mã nhóm vật tư** | **TK vật tư** | **Mã Kho** | **Mã vị trí**
 *   | **Mã bộ phận** | **Mã hợp đồng** | **Mã dạng NX** | **Tài khoản ĐƯ**
 *   | **Theo ĐVT** (`Chứng từ`) | ☑ **Tính các PS điều chuyển kho**.
 *
 * 🔑 `@pDVT` — 4 lựa chọn: `0` Chứng từ · `1` Kho · `2` Mua · `3` Bán.
 * 🔑 `@pLoai_pn` — loại phiếu nhập (form gốc `cboLoai_pn` — `asGetVoucherInfoByNXT
 *   @pNxt='1'` cho phiếu nhập + `""` Tất cả).
 * 🔑 `@pPSDC` — checkbox **Tính các PS điều chuyển kho** (form gốc mặc định
 *   KHÔNG tick — ảnh người dùng đã tick; Portal để trống mặc định).
 * 🔑 Form gốc `LoadData()` gửi **""** cho `pMa_NhKH`/`pMa_PLKH1/2/3`/`pLoai_gd`/
 *   `pMa_spct`/`pMa_lo`/`pMa_phi` (không có ô nhập) → Portal giữ `''`.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - `pNgay1`/`pNgay2` để `null` (2 property duy nhất còn `null`) → SP trả
 *     **0 dòng**; `''`/date → **104 dòng / 14 cột**
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer
 *   - filter chỉ 11 ô (thiếu Loại phiếu nhập / Nhóm vật tư / Mã vị trí /
 *     Mã bộ phận / Mã dạng NX / TK đối ứng / Theo ĐVT / PS điều chuyển)
 *
 * SP `asINRptTHN01` — **27 tham số** (khớp payload): `@pMa_cty, @pNgay1, @pNgay2,
 * @pCtu1, @pCtu2, @pMa_kh, @pMa_NhKH, @pMa_PLKH1/2/3, @pLoai_pn, @pLoai_gd,
 * @pMa_Hd, @pMa_vt, @pMa_kho, @pMa_vitri, @pMa_bp, @pMa_spct, @pTK_VT, @pTk_Du,
 * @pNhom_VT, @pPSDC, @pMa_nx, @pMa_lo, @pMa_phi, @pMa_NT, @pDVT`.
 */
class Inrptthn01 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pCtu1 = '';

    public string $pCtu2 = '';

    public string $pMa_kh = '';

    public string $pMa_NhKH = '';

    public string $pMa_PLKH1 = '';

    public string $pMa_PLKH2 = '';

    public string $pMa_PLKH3 = '';

    public string $pLoai_pn = '';

    public string $pLoai_gd = '';

    public string $pMa_Hd = '';

    public string $pMa_vt = '';

    public string $pMa_kho = '';

    public string $pMa_vitri = '';

    public string $pMa_bp = '';

    public string $pMa_spct = '';

    public string $pTK_VT = '1561';

    public string $pTk_Du = '';

    public string $pNhom_VT = '';

    public string $pPSDC = '';

    public string $pMa_nx = '';

    public string $pMa_lo = '';

    public string $pMa_phi = '';

    public string $pMa_NT = 'VND';

    public string $pDVT = '0';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'TỔNG HỢP HÀNG NHẬP KHO';

    protected function spClass(): string
    {
        return AsINRptTHN01::class;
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
            'pCtu1' => trim($this->pCtu1),
            'pCtu2' => trim($this->pCtu2),
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_NhKH' => trim($this->pMa_NhKH),
            'pMa_PLKH1' => trim($this->pMa_PLKH1),
            'pMa_PLKH2' => trim($this->pMa_PLKH2),
            'pMa_PLKH3' => trim($this->pMa_PLKH3),
            'pLoai_pn' => trim($this->pLoai_pn),
            'pLoai_gd' => trim($this->pLoai_gd),
            'pMa_Hd' => trim($this->pMa_Hd),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_vitri' => trim($this->pMa_vitri),
            'pMa_bp' => trim($this->pMa_bp),
            'pMa_spct' => trim($this->pMa_spct),
            'pTK_VT' => trim($this->pTK_VT),
            'pTk_Du' => trim($this->pTk_Du),
            'pNhom_VT' => trim($this->pNhom_VT),
            'pPSDC' => trim($this->pPSDC),
            'pMa_nx' => trim($this->pMa_nx),
            'pMa_lo' => trim($this->pMa_lo),
            'pMa_phi' => trim($this->pMa_phi),
            'pMa_NT' => trim($this->pMa_NT),
            'pDVT' => trim($this->pDVT),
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
        return view('catalog::in.rpt.inrptthn01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
