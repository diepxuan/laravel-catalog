<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptTH02;
use Illuminate\Contracts\View\View;

/**
 * Tổng hợp bán hàng theo kỳ (SORptTH02, menu 06.20.11 / 06.20.71 / 06.20.74).
 *
 * Form gốc `frmSORptTH02.cs` (decompiled):
 *   Mẫu báo cáo | Tiêu đề `TỔNG HỢP BÁN HÀNG THEO KỲ`
 *   | **Từ tháng `1`** (`txtTu_Thang`) | **Năm** (`txtNam` = năm tài chính)
 *   | **Số kỳ `1`** (`txtSo_Ky`) | **Loại** (`cboLoai`: Theo tháng/Quý/Năm)
 *   | **Loại chứng từ** (`cboLoai_CT` = `asSIGetDmSo_ct` + "(Tất cả)")
 *   | **Mã ngoại tệ** | checkbox **Ngoại tệ** (`optNt` → `pIs_NT`)
 *
 * SP `asSORptTH02` — **8 tham số**: `@pma_cty INT, @pThang INT, @pNam INT,
 * @pSo_ky INT, @pLoai NVARCHAR(5), @pLoai_CT NVARCHAR(3), @pMa_nt NVARCHAR(3),
 * @pIs_NT BIT`.
 *
 * 🔑 `@pLoai` (5 ký tự): `THANG` (Theo tháng) · `QUY` (Theo Quý) · `NAM` (Theo Năm)
 *   → `CASE @pLoai WHEN 'THANG' THEN 1 WHEN 'QUY' THEN 3 WHEN 'NAM' THEN 12`.
 * 🔑 `@pLoai_CT`: `''` (Tất cả) hoặc `SO1/SO3/SO4/SO5` từ `asSIGetDmSo_ct`.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - Component để **`null` toàn bộ 11 property** → SP trả 0 dòng (bug pattern)
 *   - **5 property thừa**: `ploai`, `par`, `p2`, `pSoLoai`, `pSoQuy` — không phải
 *     tham số SP (`INFORMATION_SCHEMA.PARAMETERS` chỉ 8) → đã bỏ khỏi payload
 *   - `pThang` phải là **số** (int) — `pThang='thang'` → lỗi "Error converting
 *     data type nvarchar to int"
 *   - Thiếu Mẫu báo cáo / Tiêu đề / timer
 *   - SP trả **2313 dòng** (2016 dữ liệu kỳ 1) → cần cap 300
 */
class Sorptth02 extends AbstractReport
{
    /** Từ tháng — form gốc `txtTu_Thang.Value = 1`. */
    public string $pThang = '1';

    /** Năm — `txtNam.Value = SystemInformations.FinancialYear`. */
    public string $pNam = '';

    /** Số kỳ — form gốc `txtSo_Ky.Value = 1`. */
    public string $pSo_ky = '1';

    /** Loại kỳ: THANG | QUY | NAM (form gốc `cboLoai`). */
    public string $pLoai = 'THANG';

    /** Loại chứng từ: '' (Tất cả) | SO1 | SO3 | SO4 | SO5 (`asSIGetDmSo_ct`). */
    public string $pLoai_CT = '';

    /** Mã ngoại tệ (`txtMa_Nt`). */
    public string $pMa_nt = '';

    /** Checkbox Ngoại tệ (`optNt.Checked`) — BIT. */
    public string $pIs_NT = '0';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo form gốc. */
    public string $pTieu_de = 'TỔNG HỢP BÁN HÀNG THEO KỲ';

    protected function spClass(): string
    {
        return AsSORptTH02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pThang' => $this->pThang,
            'pNam' => $this->pNam,
            'pSo_ky' => $this->pSo_ky,
            'pLoai' => trim($this->pLoai),
            'pLoai_CT' => trim($this->pLoai_CT),
            'pMa_nt' => trim($this->pMa_nt),
            'pIs_NT' => $this->pIs_NT,
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        // Năm mặc định theo năm hiện tại (SystemInformations.FinancialYear).
        if ('' === $this->pNam) {
            $this->pNam = (string) now()->year;
        }
    }

    /**
     * SP tra 2313 dong (ky 1) -> gioi han 300 dong cho UI.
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
        return view('catalog::so.rpt.sorptth02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
