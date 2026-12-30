<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsF5GLRptNKC06;
use Illuminate\Contracts\View\View;

/**
 * Task 489 — GL: F5 Sổ chi tiết một tài khoản (F5GLRptNKC06), menu 02.80.05.
 *
 * Route: `gl.rpt.glrptf5nkc06` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asF5GLRptNKC06` — **6 tham số**: `@pMa_cty, @pTk, @pTk_du, @pNgay_ct1,
 * @pNgay_ct2, @pMa_Nt` (so với `asF5GLRptNKC07` chỉ có 5 — không có `@pTk_du`).
 *
 * 🔑 Dữ liệu thật (cty 001): `pTk='131'` kỳ 2026-12 → **448 dòng / 21 cột**;
 * ca năm 2026 → **13.816 dòng** (cap 300); `pTk=''` kỳ 2026-12 → 1379 dòng.
 *
 * Form gốc: `frmF5GLRptNKC06` — menu F5 là drilldown (không có form lọc riêng).
 */
class Glrptf5nkc06 extends AbstractReport
{
    public string $pTk = '';

    public string $pTk_du = '';

    public string $Ngay_ct1 = '';

    public string $Ngay_ct2 = '';

    public string $pMa_nt = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'SỔ CHI TIẾT MỘT TÀI KHOẢN';

    protected function spClass(): string
    {
        return AsF5GLRptNKC06::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pTk' => trim($this->pTk),
            'pTk_du' => trim($this->pTk_du),
            'pNgay_ct1' => $this->Ngay_ct1,
            'pNgay_ct2' => $this->Ngay_ct2,
            'pMa_Nt' => trim($this->pMa_nt),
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

        $this->Ngay_ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->Ngay_ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    /**
     * SP tra 13.816 dong (ca nam 2026) -> gioi han 300 dong cho UI.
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
        return view('catalog::gl.rpt.glrptf5nkc06', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
