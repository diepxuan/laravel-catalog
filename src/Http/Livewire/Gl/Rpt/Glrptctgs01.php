<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptCTGS01;
use Illuminate\Contracts\View\View;

/**
 * Sổ đăng ký chứng từ ghi sổ (GLRptCTGS01, menu 02.20.11).
 *
 * Giao diện SimbaERP (ảnh `glrptctgs01-so-dang-ky-chung-tu-ghi-so-loc.webp`
 * + form gốc frmGLRptCTGS01.cs):
 *   Mẫu báo cáo `1. Sổ đăng ký chứng từ ghi sổ` | Tiêu đề `SỔ ĐĂNG KÝ CHỨNG TỪ GHI SỔ`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *
 * SP `asGLRptCTGS01` — **3 tham số**: `@pMa_cty, @pNgay_ct1, @pNgay_ct2`
 * = `LoadData()` (CompanyID, `txtNgay1`, `txtNgay2` — form gốc gửi thêm
 * `txtMa_Nt` nhưng SP **không có** tham số ngoại tệ).
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-27):
 *   - `pNgay1`/`pNgay2` để `null` → `string = ''` + `component.timer` +
 *     `syncTimer()`
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer / radio VND-Ngoại tệ
 *   - 2 label thô (`Từ ngày`, `Đến ngày`)
 *
 * Dữ liệu thật: SP SUM từ **`glctgs`** (bảng **0 dòng**) → **0 dòng** mọi kỳ
 * (đúng dữ liệu, KHÔNG phải lỗi). `glct(001)` = 812.042 dòng (không dùng).
 */
class Glrptctgs01 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ ĐĂNG KÝ CHỨNG TỪ GHI SỔ';

    /** Mã ngoại tệ — UI-only (SP không có tham số ngoại tệ). */
    public string $pMa_Nt = 'VND';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT'. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsGLRptCTGS01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay_ct1' => $this->pNgay1,
            'pNgay_ct2' => $this->pNgay2,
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
        return view('catalog::gl.rpt.glrptctgs01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
