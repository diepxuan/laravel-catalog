<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT01;
use Illuminate\Contracts\View\View;

/**
 * Bảng kê hoá đơn, chứng từ HHDV mua vào (GLRptBCT01, menu 02.40.02).
 *
 * Giao diện SimbaERP (ảnh `glrptbct01-bang-ke-hoa-don-mua-vao-loc.webp`):
 *   Mẫu báo cáo `1. Bảng kê hoá đơn, chứng từ hàng hoá, dịch vụ mua vào`
 *   | Tiêu đề `BẢNG KÊ HOÁ ĐƠN, CHỨNG TỪ HÀNG HOÁ, DỊCH VỤ MUA VÀO`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **Thuế suất `0.00`** | **Tài khoản thuế `331`** | **Tài khoản đ/ư**
 *   | **Mã bộ phận**.
 *
 * SP `asGLRptBCT01` — **8 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pThue_suat INT,
 * @pTk_thue NVARCHAR(20), @pTk_du NVARCHAR(20), @pMa_bp NVARCHAR(20),
 * @pMau_bc INT`.
 *
 * 🔑 BUG ĐÃ SỬA (2026-12-26):
 *   - `pThue_suat` mặc định **10** → phải **0** (form gốc `txtThue_suat.Text = "0.00"`
 *     + ảnh `0.00`); SP `@pThue_suat INT = 5` — comment "Neu = 0 thi lay het".
 *   - `pTk_thue` mặc định trống → ảnh **`331`** (form gốc `txtTk`).
 *   - `pNgay1`/`pNgay2` để `null` → `string ''` + `syncTimer()`.
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer; 5 label thô.
 *
 * ⚠️ DỮ LIỆU THẬT (cty 001): SP trả **1 dòng header** `#GLRpt_TPS` (20 cột) với
 * mọi kỳ — module GL chưa có chứng từ mua vào ở cty 001.
 */
class Glrptbct01 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Thuế suất — mặc định 0.00 theo ảnh + form gốc (0 = lấy hết). */
    public int $pThue_suat = 0;

    /** Tài khoản thuế — mặc định 331 theo ảnh. */
    public string $pTk_thue = '331';

    public string $pTk_du = '';

    public string $pMa_bp = '';

    /** Mẫu báo cáo — cboMau_bc.SelectedIndex (int). */
    public int $pMau_bc = 0;

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG KÊ HOÁ ĐƠN, CHỨNG TỪ HÀNG HOÁ, DỊCH VỤ MUA VÀO';

    protected function spClass(): string
    {
        return AsGLRptBCT01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pThue_suat' => $this->pThue_suat,
            'pTk_thue' => trim($this->pTk_thue),
            'pTk_du' => trim($this->pTk_du),
            'pMa_bp' => trim($this->pMa_bp),
            'pMau_bc' => $this->pMau_bc,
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
        return view('catalog::gl.rpt.glrptbct01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
