<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptCTGS02;
use Illuminate\Contracts\View\View;

/**
 * Chứng từ ghi sổ (GLRptCTGS02, menu 02.30.02).
 *
 * Giao diện SimbaERP (ảnh `glrptctgs02-chung-tu-ghi-so-loc.webp`):
 *   Mẫu báo cáo `1. Chứng từ ghi sổ` | Tiêu đề `CHỨNG TỪ GHI SỔ`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **Chứng từ từ số → đến số** | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26): component khai báo `pCtu2` nhưng **KHÔNG có
 * property `pCtu2` và KHÔNG truyền vào payload**, còn wrapper `AsGLRptCTGS02`
 * cũng chỉ gửi 4/5 tham số (thiếu `pCtu2`). Filter lại bind `wire:model="pCtu2"`
 * → ô "đến số" vô dụng (bug im lặng).
 *
 * SP `asGLRptCTGS02`: `@pMa_cty, @pNgay_ct1, @pNgay_ct2, @pCtu1, @pCtu2`
 * (`@pCtu1` trống → `SPACE(12)`, `@pCtu2` trống → `'zzzzzzzzzzzz'`).
 * `@pMa_Nt` bị comment trong SP → ô Mã ngoại tệ là **UI-only**, không truyền.
 *
 * ⚠️ 0 dòng: SP lọc `glct.so_lo BETWEEN @pCtu1 AND @pCtu2` và cập nhật
 * `dien_giai` từ `glctgs` — bảng **`GlCtGs` = 0 dòng** (cty 001 dùng Nhật ký
 * chung) → báo cáo luôn 0 dòng, không phải bug code.
 */
class Glrptctgs02 extends AbstractReport
{
    public string $pNgay_ct1 = '';

    public string $pNgay_ct2 = '';

    /** Chứng từ từ số. */
    public string $pCtu1 = '';

    /** Chứng từ đến số — **bổ sung 2026-12-26** (trước đây thiếu). */
    public string $pCtu2 = '';

    /** Mã ngoại tệ — UI-only (SP không có tham số @pMa_Nt). */
    public string $pMa_Nt = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'CHỨNG TỪ GHI SỔ';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsGLRptCTGS02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay_ct1' => $this->pNgay_ct1,
            'pNgay_ct2' => $this->pNgay_ct2,
            'pCtu1' => trim($this->pCtu1),
            'pCtu2' => trim($this->pCtu2),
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

        $this->pNgay_ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay_ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_Nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptctgs02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
