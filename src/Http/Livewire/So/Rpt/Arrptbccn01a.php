<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN01a;

/**
 * ARRptBCCN01a — Sổ chi tiết công nợ nhiều khách hàng / nhiều nhà cung cấp.
 *
 * Menus (dùng chung 1 DLL ARRptBCCN01a):
 *   06.30.17 SO  so.rpt.arrptbccn01a063017   mau 01
 *   06.30.41 SO  so.rpt.arrptbccn01a063041   mau 02 (in liên tục)
 *   10.30.14 PO  po.rpt.arrptbccn01a103014   mau 01
 *   10.30.27 PO  po.rpt.arrptbccn01a103027   mau 02 (in liên tục)
 *
 * Giao diện SimbaERP (ảnh `arrptbccn01a-so-chi-tiet-cong-no-nhieu-khach-hang-loc.webp`
 * + form gốc frmARRptBCCN01a.cs):
 *   Mẫu báo cáo `1. Sổ chi tiết công nợ nhiều khách hàng (in liên tục)`
 *   | Tiêu đề `SỔ CHI TIẾT CÔNG NỢ NHIỀU KHÁCH HÀNG`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **Tài khoản `131`** | **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *
 * SP `asARRptBCCN01a` — **6 tham số**: `@ma_cty, @Ngay1, @Ngay2, @Tk, @ma_kh,
 * @ma_nt` = `LoadData()` (CompanyID, `txtNgay1`, `txtNgay2`, `txtTk`,
 * **`""` cố định cho ma_kh**, `txtMa_Nt`).
 *
 * ⚠️ 4 BUG ĐÃ SỬA (2026-12-27):
 *   - `pNgay1`/`pNgay2` để `null` → SP trả **0 dòng** → `string = ''` + timer
 *   - **`Tk` mặc định `''`** → ảnh `Tài khoản 131` → **`'131'`**
 *     (form gốc còn `ValidData()`: `txtTk.Text.Trim().Length == 0` → return false
 *     → **bắt buộc nhập Tài khoản**)
 *   - filter có ô `Mã khách hàng / NCC` nhưng **form gốc gửi `""` cố định** cho
 *     `ma_kh` (không có ô nhập) → ẩn, giữ hidden để payload đủ 6 tham số
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer / radio VND-Ngoại tệ; 4 alias thiếu
 *     `pMau` (06.30.17=01, 06.30.41=02, 10.30.14=01, 10.30.27=02)
 *
 * Dữ liệu thật (cty 001): `Tk='131'` kỳ 2026-12 → **310 dòng / 17 cột**;
 * kỳ 2026-01..12 → 373; `Tk=''` → 360; `pNgay = null` → 0.
 */
class Arrptbccn01a extends AbstractReport
{
    public string $pNgay1 = '';
    public string $pNgay2 = '';
    /** Tai khoan cong no — BAT BUOC (form goc ValidData); anh: 131. */
    public string $Tk = '131';
    /** Ma khach hang/NCC — form goc gui "" co dinh (khong co o nhap). */
    public string $ma_kh = '';
    public string $ma_nt = '';

    /** Radio chon loai tien: 'VND' hoac 'NT' (anh: (•) VND). */
    public string $pLoaiNt = 'VND';

    /** Mau bao cao (sysReportInfo.ma_mau): 01 / 02 (in lien tuc). */
    public ?string $pMau = '01';

    /** Tieu de bao cao — theo anh SimbaERP. */
    public string $pTieu_de = 'SỔ CHI TIẾT CÔNG NỢ NHIỀU KHÁCH HÀNG';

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
            $this->ma_nt = 'VND';
        } elseif ('VND' === $this->ma_nt) {
            $this->ma_nt = '';
        }
    }

    protected function spClass(): string
    {
        return AsARRptBCCN01a::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'ma_cty' => (string) \CatalogService::company()->id,
            'Ngay1' => $this->pNgay1,
            'Ngay2' => $this->pNgay2,
            'Tk' => (string) $this->Tk,
            'ma_kh' => (string) $this->ma_kh,
            'ma_nt' => (string) $this->ma_nt,
        ];
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('catalog::so.rpt.arrptbccn01a', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
