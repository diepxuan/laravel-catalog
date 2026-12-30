<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsARRptF5BCCN;
use Illuminate\Contracts\View\View;

/**
 * Task 498 — SO/AR: F5 Bảng cân đối phát sinh/Tổng hợp số dư công nợ
 * (ARRptF5BCCN), menu 06.80.26.
 *
 * Route: `so.rpt.arrptf5bccn` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asARRptF5BCCN` — **6 tham số**: `@ma_cty, @Tk, @ma_kh, @Ngay1, @Ngay2,
 * @ma_nt` (⚠️ tên tham số **Pascal/camel đặc biệt**: `ma_cty`, `Tk`, `ma_kh`,
 * `Ngay1`, `Ngay2`, `ma_nt` — không có tiền tố `p`).
 *
 * 🔑 Dữ liệu thật (cty 001, kỳ 2026-12): tất cả lọc rỗng → **3 dòng / 23 cột**.
 *
 * Form gốc: menu `06.80.26` (`dllName = Framework`) — menu F5 drilldown.
 *
 * Ghi chú: menu `06.80.23` (`asARRptF5BCCN04`) là biến thể 10 tham số nhưng SP
 * dùng `PRINT @str` + `sp_executesql` với `@ParamDefines` không gán → lỗi
 * IMSSP "The active result for the query contains no fields" — không dùng được
 * qua wrapper/PDO ở thời điểm port.
 */
class Arrptf5bccn extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    public string $pTk = '';

    public string $pMa_kh = '';

    public string $pMa_nt = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ';

    protected function spClass(): string
    {
        return AsARRptF5BCCN::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'ma_cty' => (string) \CatalogService::company()->id,
            'Tk' => trim($this->pTk),
            'ma_kh' => trim($this->pMa_kh),
            'Ngay1' => $this->pngay1,
            'Ngay2' => $this->pngay2,
            'ma_nt' => trim($this->pMa_nt),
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

        $this->pngay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pngay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::so.rpt.arrptf5bccn', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
