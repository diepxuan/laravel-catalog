<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS01;
use Illuminate\Contracts\View\View;

/**
 * Thẻ tài sản — báo cáo biến động tài sản cố định (FARptBCTS01, menu 20.20.10).
 *
 * Giao diện theo **form gốc** `frmFARptBCTS01.cs` (decompiled, FA module
 * **chưa có ảnh** trong simba-docs):
 *   Mẫu báo cáo | Tiêu đề | **Đến ngày** (`txtNgay2`) | **Mã TS** (`txtMa_ts`,
 *   lookup MA_TS) | radio VND/Ngoại tệ (`optVND`/`optNt`, ẩn `txtMa_Nt`)
 *
 * Form gốc `LoadData()` (4 tham số): CompanyID, `txtNgay2.Value`, `txtMa_ts.Text`,
 * `""` (`pMa_ts_all`).
 *
 * 🔑 BUG ĐÃ SỬA (2026-12-26): SP `asFARptBCTS01` trả **2 result set**
 * (rowset 0 = biến động, rowset 1 = danh sách TS có cột `tag`) —
 * `ProcedureCaller::call()` (DB::select) chỉ đọc rowset đầu → **mất danh sách
 * tài sản**. Form gốc: `PhSource = Tables[1]`, `CtSource = Tables[0]`.
 * Wrapper đã thêm `callWithDataSets()` (PDO rowset loop) + component bật
 * `usesDataSets()`, `detailKey = 'ma_ts'`.
 *
 * Kết quả: cty 001 = **0 dòng** (không có TS); cty 002 = **2 dòng** biến động
 * + **1 dòng** danh sách TS (TS001 "mặt bằng showroom").
 */
class Farptbcts01 extends AbstractReport
{
    /** Đến ngày (mặc định cuối tháng hiện tại). */
    public string $pNgay = '';

    /** Mã TS — lookup MA_TS. */
    public string $pMa_ts = '';

    /** pMa_ts_all — form gốc luôn gửi "" (danh sách TS chọn in, nâng cao). */
    public string $pMa_ts_all = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'THẺ TÀI SẢN';

    /** Radio chọn loại tiền (form gốc optVND/optNt — chỉ UI). */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsFARptBCTS01::class;
    }

    /** SP trả 2 result set (Master-Detail). */
    protected function usesDataSets(): bool
    {
        return true;
    }

    /** Khóa liên kết master-detail: cả 2 rowset đều có cột `ma_ts`. */
    public string $detailKey = 'ma_ts';

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pNgay' => $this->pNgay,
            'pMa_ts' => trim($this->pMa_ts),
            'pMa_ts_all' => trim($this->pMa_ts_all),
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $this->syncTimer();
    }

    /**
     * Dong bo "Den ngay" tu bo chon ky (component.timer).
     */
    private function syncTimer(): void
    {
        $timer = \CatalogService::timer();

        $this->pNgay = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::fa.rpt.farptbcts01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
