<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC07;
use Illuminate\Contracts\View\View;

/**
 * Task 337 — GL: Sổ chữ T của một tài khoản (GLRptNKC07).
 *
 * 🔑 RÀ SOÁT ẢNH `glrptnkc07-so-chi-tiet-cua-mot-tai-khoan-loc.webp` + form gốc
 * `frmGlRptNkc07.cs`:
 *   1. **Thiếu Mẫu báo cáo + Tiêu đề** ("SỔ CHỮ T CỦA MỘT TÀI KHOẢN").
 *   2. Nhãn tiếng Việt: ảnh ghi **Kỳ báo cáo** (tháng + 01/12→31/12),
 *      **Tài khoản** (default **331**), **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *   3. 🔑 **`Tài khoản` BẮT BUỘC** — `ValidData()` = `ChkEmtyTextBox(txtTk)`.
 *   4. Filter có field **`pNhom_tk`** nhưng SP chỉ **5 tham số** (không có
 *      pNhom_tk) → bỏ khỏi filter.
 *
 * SP `asGLRptNKC07` — **5 tham số**: `@pMa_Cty, @Ngay_ct1, @Ngay_ct2, @pTk,
 * @pMa_nt`.
 * `LoadData()` = (CompanyID, txtNgay1, txtNgay2, txtTk, txtMa_Nt).
 */
class Glrptnkc07 extends AbstractReport
{
    public ?string $Ngay_ct1 = null;

    public ?string $Ngay_ct2 = null;

    public ?string $pTk = null;

    public ?string $pMa_nt = null;

    /** Mẫu báo cáo (cboMau_bc). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo (txtTieu_De). */
    public string $pTieu_de = 'SỔ CHỮ T CỦA MỘT TÀI KHOẢN';

    protected function initialiseFilters(): void
    {
        $this->Ngay_ct1 ??= now()->startOfMonth()->toDateString();
        $this->Ngay_ct2 ??= now()->endOfMonth()->toDateString();
        $this->pTk ??= '331';
        $this->pMa_nt ??= 'VND';
    }

    /**
     * Form gốc ValidData(): Tài khoản BẮT BUỘC (ChkEmtyTextBox(txtTk)).
     */
    protected function validateReport(): void
    {
        $this->validate([
            'pTk' => ['required', 'string', 'max:20'],
        ], [
            'pTk.required' => 'Phải nhập Tài khoản.',
        ]);
    }

    protected function spClass(): string
    {
        return AsGLRptNKC07::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'Ngay_ct1' => $this->Ngay_ct1,
            'Ngay_ct2' => $this->Ngay_ct2,
            'pTk' => $this->pTk,
            'pMa_nt' => $this->pMa_nt,
        ];
    }

    /**
     * Gioi han 300 dong (nhat quan cac report khac).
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
        return view('catalog::gl.rpt.glrptnkc07', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
