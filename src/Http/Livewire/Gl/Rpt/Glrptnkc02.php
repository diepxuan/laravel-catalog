<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC02;
use Illuminate\Contracts\View\View;

/**
 * Sổ nhật ký chung (GLRptNKC02, menu 02.25.05).
 *
 * Giao diện SimbaERP (ảnh `glrptnkc02-so-nhat-ky-chung-loc.webp` + form gốc
 * `frmGlRptNkc02.cs`):
 *   Mẫu báo cáo `1. Sổ nhật ký chung` | Tiêu đề `SỔ NHẬT KÝ CHUNG`
 *   | Kỳ báo cáo (Cả năm + 01/01–31/12/2026)
 *   | **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *
 * SP `asGLRptNKC02` — **4 tham số**: `@pMa_cty, @pNgay_ct1, @pNgay_ct2, @pMa_Nt`
 * = `LoadData()` (CompanyID, `txtNgay1`, `txtNgay2`, `txtMa_Nt`).
 *
 * 🔑 BUG ĐÃ SỬA (2026-12-27):
 *   - `pNgay1`/`pNgay2` để `null` → SP trả **1 dòng rỗng** (không phải lỗi);
 *     kỳ cả năm → **31625 dòng** → **cap 300**
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer / radio VND-Ngoại tệ
 *   - 3 label thô
 *
 * Dữ liệu thật (cty 001): kỳ 2026-01..12 `pMa_Nt='VND'` → **31625 dòng / 24 cột**;
 * kỳ 2026-12 → 1087 dòng; `pNgay = null` → 1 dòng.
 */
class Glrptnkc02 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pMa_Nt = 'VND';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT'. */
    public string $pLoaiNt = 'VND';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ NHẬT KÝ CHUNG';

    protected function spClass(): string
    {
        return AsGLRptNKC02::class;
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
            'pMa_Nt' => trim($this->pMa_Nt),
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

    /**
     * SP tra 31625 dong (ca nam) -> gioi han 300 dong cho UI.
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
        return view('catalog::gl.rpt.glrptnkc02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
