<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTC04;
use Illuminate\Contracts\View\View;

/**
 * Báo cáo lưu chuyển tiền tệ — phương pháp trực tiếp (GLRptBCTC04, menu 02.50.11).
 *
 * Giao diện SimbaERP (ảnh `glrptbctc04-luu-chuyen-tien-te-truc-tiep-loc.webp`
 * + form gốc `frmGlRptBctc04.cs`):
 *   Mẫu báo cáo `1. Báo cáo lưu chuyển tiền tệ (pp trực tiếp)`
 *   | Tiêu đề `BÁO CÁO LƯU CHUYỂN TIỀN TỆ`
 *   | **Kỳ báo cáo** (tháng 1 + 01/01–31/01/2026)
 *   | **Kỳ trước** (tháng 1 + 01/01–31/01/2025)
 *   | **Mã ngoại tệ** + radio VND/Ngoại tệ | nút `Thực hiện` + `KB Công thức`.
 *
 * 🔑 `@pQd_cdkt` = **`CompanyInformations.Qd_cdkt`** (form gốc `LoadData()` dòng 431)
 *   → Portal phải lấy **`syscompany.qd_cdkt`** của công ty đang chọn
 *   (cty 001 = **`48`**; `glmaubctc04.so_qd` = 48 / 200).
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26) — **phát hiện nguyên nhân 0 dòng**:
 *   - `pQd_cdkt` để `null` → SP trả **0 dòng trong 0s** (không phải chậm)
 *   - `pQd_cdkt='200'` → **30 dòng / 20 cột** nhưng SP chạy **~94s**
 *   - tất cả property `?string = null` → `string = ''`
 *   - thiếu Mẫu báo cáo / Tiêu đề / **Kỳ trước** (`pNgay_Ct01`/`pNgay_Ct02`) / timer
 *
 * Tham số SP — **8**: `@pMa_Cty, @pQd_cdkt, @pNgay_Ct1, @pNgay_Ct2, @pNgay_Ct01,
 * @pNgay_Ct02, @pMau, @pMa_nt`.
 *
 * ⚠️ **HIỆU NĂNG**: SP chạy ~94s cho kỳ 1 tháng (test 2026-01) → tránh gọi lặp.
 */
class Glrptbctc04 extends AbstractReport
{
    public string $pQd_cdkt = '';

    public string $pNgay_Ct1 = '';

    public string $pNgay_Ct2 = '';

    public string $pNgay_Ct01 = '';

    public string $pNgay_Ct02 = '';

    public string $pMau = '01';

    public string $pMa_nt = '';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BÁO CÁO LƯU CHUYỂN TIỀN TỆ';

    protected function spClass(): string
    {
        return AsGLRptBCTC04::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pQd_cdkt' => $this->pQd_cdkt ?: (string) (\CatalogService::company()?->qd_cdkt ?? ''),
            'pNgay_Ct1' => $this->pNgay_Ct1,
            'pNgay_Ct2' => $this->pNgay_Ct2,
            'pNgay_Ct01' => $this->pNgay_Ct01,
            'pNgay_Ct02' => $this->pNgay_Ct02,
            'pMau' => $this->pMau,
            'pMa_nt' => $this->pMa_nt,
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $company = \CatalogService::company();
        if ('' === $this->pQd_cdkt) {
            $this->pQd_cdkt = (string) ($company?->qd_cdkt ?? '');
        }

        $this->syncTimer();
    }

    /**
     * Dong bo ky bao cao + ky truoc tu bo chon ky (component.timer).
     */
    private function syncTimer(): void
    {
        $timer = \CatalogService::timer();

        $this->pNgay_Ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay_Ct2 = (string) ($timer['to'] ?? now()->toDateString());

        if ('' === $this->pNgay_Ct01) {
            $this->pNgay_Ct01 = now()->subYear()->startOfMonth()->toDateString();
        }
        if ('' === $this->pNgay_Ct02) {
            $this->pNgay_Ct02 = now()->subYear()->endOfMonth()->toDateString();
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbctc04', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
