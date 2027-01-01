<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptBK01;
use Illuminate\Contracts\View\View;

/**
 * Thông tin tính giá NTXT — bảng kê chứng từ tồn kho (INRptBK01, menu 14.20.26).
 *
 * Giao diện SimbaERP (form gốc `frmINRptBK01.cs`):
 *   Mẫu báo cáo | Tiêu đề | **Năm** | **Tháng** | **Mã vật tư** | **Mã kho**.
 *   (`txtNgay1/2`, `cboKyBc`, `txtMa_Nt`, `lblKyBc`, `lblMa_nt` **`Visible=false`**.)
 *
 * SP `asINRptBK01` — **5 tham số**: `@pma_cty, @pNam, @pThang, @pMa_vt,
 * @pMa_kho` = `LoadData()` (CompanyID, `txtYear`, `txtMonth`, `txtMa_vt`,
 * `txtMa_kho`).
 *
 * 🔑 BUG ĐÃ SỬA (2026-12-27):
 *   - `pNam` mặc định `null` → `int now()->year`; `pThang` `1` → `now()->month`
 *     (form gốc để `txtYear.Text = "0"`, `txtMonth.Text = "0"` → `ValidData()`
 *      yêu cầu tháng 1..12 nên demo gốc phải nhập tay)
 *   - thiếu **Mẫu báo cáo** (`cboMau_bc`) + **Tiêu đề** (`txtTieu_De`)
 *   - form gốc **KHÔNG** có ô `Mã ngoại tệ`/kỳ ngày → Portal không thêm
 *   - thêm `component.timer`? KHÔNG — form gốc chỉ có Năm/Tháng (không có
 *     khoảng ngày); Portal giữ Năm + Tháng như ảnh.
 *
 * Dữ liệu thật: SP đọc **`LogFifo`** (bảng **0 dòng**) → **0 dòng** mọi năm/tháng
 * (đúng dữ liệu, KHÔNG phải lỗi).
 */
class Inrptbk01 extends AbstractReport
{
    public ?int $pNam = null;

    public int $pThang = 1;

    public string $pMa_vt = '';

    public string $pMa_kho = '';

    /** Mau bao cao (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tieu de bao cao — theo form goc `txtTieu_De`. */
    public string $pTieu_de = 'BẢNG KÊ CHỨNG TỪ TỒN KHO';

    protected function initialiseFilters(): void
    {
        $this->pNam ??= (int) now()->year;
        $this->pThang = (int) now()->month;
    }

    protected function validateReport(): void
    {
        $this->validate([
            'pNam' => ['required', 'integer', 'min:1990', 'max:2100'],
            'pThang' => ['required', 'integer', 'min:1', 'max:12'],
        ], [
            'pNam.required' => 'Phải nhập năm.',
            'pThang.required' => 'Phải chọn tháng.',
        ]);
    }

    protected function spClass(): string
    {
        return AsINRptBK01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pNam' => $this->pNam,
            'pThang' => $this->pThang,
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_kho' => trim($this->pMa_kho),
        ];
    }

    public function render(): View
    {
        return view('catalog::in.rpt.inrptbk01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
