<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCPT02;
use Illuminate\Contracts\View\View;

/**
 * Bảng cân đối phát sinh một TK theo ngày (GLRptBCPT02, menu 02.60.05).
 *
 * Giao diện SimbaERP (ảnh `glrptbcpt02-bang-can-doi-phat-sinh-mot-tk-theo-ngay-loc.webp`
 * + form gốc frmGLRptBCPT02.cs):
 *   Mẫu báo cáo `1. Bảng cân đối phát sinh một tài khoản theo ngày`
 *   | Tiêu đề `BẢNG CÂN ĐỐI PHÁT SINH MỘT TÀI KHOẢN THEO NGÀY`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
 *   | **Tài khoản `241`** | **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *
 * SP `asGLRptBCPT02` — **5 tham số** (đúng tên, phân biệt dấu gạch dưới):
 * `@pMa_cty, @pTk, @pNgay1, @pNgay2, @pMaNt`
 * = `LoadData()` (CompanyID, `txtTk`, `txtNgay1`, `txtNgay2`, `txtMa_Nt`).
 *
 * ⚠️ 2 BUG ĐÃ SỬA (2026-12-27):
 *   1. Wrapper `AsGLRptBCPT02` chỉ gửi **1 tham số** `pMa_cty` (thiếu `pTk`,
 *      `pNgay1`, `pNgay2`, `pMaNt`) → SQL Server báo
 *      *"Procedure or function 'asGLRptBCPT02' expects parameter '@pTk',
 *      which was not supplied"* → **không thể chạy báo cáo**.
 *   2. Payload gửi key `pMa_Nt` (có gạch dưới) trong khi SP là **`@pMaNt`**
 *      → `@pMa_Nt` không tồn tại → phải gửi **`pMaNt`**.
 *   + `pNgay1/2` `null` → `string ''` + `syncTimer()`; thêm `pMau`/`pTieu_de`/timer.
 *   + `pTk` mặc định **`241`** (ảnh) — trước đây `''`.
 *
 * 🔑 `@pTk` — tài khoản cần xem cân đối phát sinh (ảnh: `241`).
 */
class Glrptbcpt02 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Tài khoản — mặc định 241 theo ảnh SimbaERP. */
    public string $pTk = '241';

    public string $pMa_Nt = 'VND';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT'. */
    public string $pLoaiNt = 'VND';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI PHÁT SINH MỘT TÀI KHOẢN THEO NGÀY';

    protected function spClass(): string
    {
        return AsGLRptBCPT02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pTk' => trim($this->pTk),
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            // SP asGLRptBCPT02 dùng @pMaNt (KHÔNG gạch dưới) — gửi đúng tên.
            'pMaNt' => trim($this->pMa_Nt),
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

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_Nt = 'VND';
        } elseif ('VND' === $this->pMa_Nt) {
            $this->pMa_Nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbcpt02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
