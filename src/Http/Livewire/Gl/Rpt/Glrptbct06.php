<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT06;
use Illuminate\Contracts\View\View;

/**
 * Phụ lục kết quả hoạt động sản xuất kinh doanh (GLRptBCT06, menu 02.40.16).
 *
 * Giao diện SimbaERP (ảnh `glrptbct06-phu-luc-kqhd-sxkd-loc.webp`):
 *   Mẫu báo cáo `1. Phụ lục kết quả hoạt động sản xuất kinh doanh`
 *   | Tiêu đề `PHỤ LỤC KẾT QUẢ HOẠT ĐỘNG SẢN XUẤT KINH DOANH`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026) | nút `Thực hiện` + `KB Công thức`.
 *
 * SP `asGLRptBCT06` — **4 tham số**: `@pMa_Cty, @pNgay1, @pNgay2, @pMau CHAR(3)='01'`.
 *
 * 🔑 `@pMau` phải là **CHUỖI `'01'`** (CHAR(3)) — không phải số.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - `pMau` kiểu **`int = 0`** (sai) → SP trả **0 dòng**
 *   - `pNgay1`/`pNgay2` để `null` → giá trị `null` (SP BCT06 không lỗi như BCT05
 *     nhưng vẫn nên truyền kỳ; dùng `string = ''` + `syncTimer()`)
 *   - `pMau = '01'` + kỳ 2026 → **20 dòng / 11 cột**
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer
 *
 * Cùng họ `GLRptBCT04`/`GLRptBCT05` (Tờ khai thuế TNDN) — `@pMau CHAR(3)='01'`.
 */
class Glrptbct06 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Mẫu báo cáo — CHAR(3), giá trị `'01'` (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'PHỤ LỤC KẾT QUẢ HOẠT ĐỘNG SẢN XUẤT KINH DOANH';

    protected function spClass(): string
    {
        return AsGLRptBCT06::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pMau' => trim($this->pMau),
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
        return view('catalog::gl.rpt.glrptbct06', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
