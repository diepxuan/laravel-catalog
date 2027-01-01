<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCCDTf03A;
use Illuminate\Contracts\View\View;

/**
 * Thực hiện đầu tư theo dự án, công trình, hạng mục công trình
 * (GLRptBCTCCDTf03A, menu 02.55.03).
 *
 * Giao diện SimbaERP (ảnh `glrptbctccdtf03a-thuc-hien-dau-tu-theo-du-an-loc.webp`):
 *   Mẫu báo cáo `1. Thực hiện đầu tư theo dự án công trình`
 *   | Tiêu đề `THỰC HIỆN ĐẦU TƯ THEO DỰ ÁN, CÔNG TRÌNH, HẠNG MỤC CÔNG TRÌNH`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
 *   | **TK xây lắp 2411** | **TK thiết bị 2412** | **TK bồi thường 2413**
 *   | **TK QLDA 2414** | **TK tư vấn 2415** | **TK khác 2418** | Mã SPCT
 *
 * 🔑 BUG ĐÃ SỬA (2026-12-26): SP `asGLRptBCTCCDTf03A` có **10 tham số**:
 * `@pTk_xl, @pTk_tb, @pTk_bt, @pTk_ql, @pTk_tv, @pTk_khac` — wrapper cũ chỉ gửi
 * 5/10 (`pMa_cty, pNgay1, pNgay2, pTk_Khac, pMa_SPCT`), filter bind 5 tên
 * property **không tồn tại** (`pTk_xaylap`, `pTk_Thietbi`, `pTk_boithuong`,
 * `pTk_QLDA`, `pTk_TuVan`) → 5 ô lọc vô dụng.
 *
 * SP default: 2411 / 2422 / 2423 / 2424 / 2425 / 2438 (như ảnh 2411/2412/2413/
 * 2414/2415/2418) — nếu trống SP tự gán 'zzz' (không lên số liệu).
 */
class Glrptbctccdtf03a extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** TK xây lắp — mặc định 2411 theo ảnh. */
    public string $pTk_xl = '2411';

    /** TK thiết bị — mặc định 2412 theo ảnh. */
    public string $pTk_tb = '2412';

    /** TK bồi thường — mặc định 2413 theo ảnh. */
    public string $pTk_bt = '2413';

    /** TK QLDA — mặc định 2414 theo ảnh. */
    public string $pTk_ql = '2414';

    /** TK tư vấn — mặc định 2415 theo ảnh. */
    public string $pTk_tv = '2415';

    /** TK khác — mặc định 2418 theo ảnh. */
    public string $pTk_khac = '2418';

    public string $pMa_SPCT = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'THỰC HIỆN ĐẦU TƯ THEO DỰ ÁN, CÔNG TRÌNH, HẠNG MỤC CÔNG TRÌNH';

    protected function spClass(): string
    {
        return AsGLRptBCTCCDTf03A::class;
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
            'pTk_xl' => trim($this->pTk_xl),
            'pTk_tb' => trim($this->pTk_tb),
            'pTk_bt' => trim($this->pTk_bt),
            'pTk_ql' => trim($this->pTk_ql),
            'pTk_tv' => trim($this->pTk_tv),
            'pTk_khac' => trim($this->pTk_khac),
            'pMa_spct' => trim($this->pMa_SPCT),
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
        return view('catalog::gl.rpt.glrptbctccdtf03a', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
