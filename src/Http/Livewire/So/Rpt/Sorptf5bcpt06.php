<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptF5BCPT06;
use Illuminate\Contracts\View\View;

/**
 * Task 202 — SO: F5 Báo cáo bán hàng hai chỉ tiêu (SORptF5BCPT06), menu 06.80.05.
 *
 * Route: `so.rpt.sorptf5bcpt06` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asSORptF5BCPT06` — **23 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pMa_ct,
 * @pMa_kh, @pMa_nhkh, @pMa_plkh1, @pMa_plkh2, @pMa_plkh3, @pMa_vt, @pMa_nhvt,
 * @pTk_vt, @pMa_kho, @pMa_Bp, @pMa_Nvkd, @pMa_Hd, @pMa_Httt, @pkhuyen_mai,
 * @pTra_ck, @pHang_ban, @pTra_lai, @pMa_nt, @pDvt`.
 *
 * 🔑 **CHECKBOX LOGIC trong SP (rất quan trọng)**:
 *   - `@pHang_ban` / `@pkhuyen_mai` / `@pTra_ck`: `''` → SP set `'0'` → sau đó
 *     `IF cả 3 = '0'` → set cả 3 = **`'-1'`** → WHERE `like '-1%'` → **0 dòng**.
 *     Phải truyền **`'1'`** cho cả 3 (`pHang_ban=pkhuyen_mai=pTra_ck='1'` → SP
 *     set cả 3 = `''` → LIKE `'%'` → lấy tất cả) → **466 dòng / 23 cột**.
 *   - `@pTra_lai`: `'1'` → SP set `'0'` (KHÔNG lấy hàng trả lại);
 *     `'0'` → SP set `''` (lấy hết). Nên `pTra_lai='0'` mới có data.
 *
 * 🔑 Dữ liệu thật (cty 001, kỳ 2026-12):
 *   - 3 checkbox = `'1'`, `pTra_lai='0'` → **466 dòng / 23 cột**
 *   - `pHang_ban='1'` + 2 kia `'0'` → 466 (vì SP set 2 kia -1 nhưng OR)
 *   - `pkhuyen_mai='1'` + 2 kia `'0'` → 0 dòng
 *   - `pTra_lai=''` → 0 dòng (đã test base)
 *
 * Form gốc: `frmSORptF5BCPT06 : frmDrilldownReport` (drilldown từ SORptBCPT06).
 */
class Sorptf5bcpt06 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    public string $pMa_ct = '';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pTk_vt = '';

    public string $pMa_kho = '';

    public string $pMa_Bp = '';

    public string $pMa_Nvkd = '';

    public string $pMa_Hd = '';

    public string $pMa_Httt = '';

    /** Checkbox hàng bán — SP: '' → '0' → -1 (0 dòng). Phải '1' để lấy tất cả. */
    public string $pkhuyen_mai = '1';

    public string $pTra_ck = '1';

    public string $pHang_ban = '1';

    /** Checkbox trả lại — SP: '1'→'0' (không lấy); '0'→'' (lấy hết). */
    public string $pTra_lai = '0';

    public string $pMa_nt = '';

    public string $pDvt = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BÁO CÁO BÁN HÀNG HAI CHỈ TIÊU';

    protected function spClass(): string
    {
        return AsSORptF5BCPT06::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pngay1,
            'pNgay2' => $this->pngay2,
            'pMa_ct' => trim($this->pMa_ct),
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_nhkh' => trim($this->pMa_nhkh),
            'pMa_plkh1' => trim($this->pMa_plkh1),
            'pMa_plkh2' => trim($this->pMa_plkh2),
            'pMa_plkh3' => trim($this->pMa_plkh3),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pTk_vt' => trim($this->pTk_vt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_Bp' => trim($this->pMa_Bp),
            'pMa_Nvkd' => trim($this->pMa_Nvkd),
            'pMa_Hd' => trim($this->pMa_Hd),
            'pMa_Httt' => trim($this->pMa_Httt),
            'pkhuyen_mai' => $this->pkhuyen_mai,
            'pTra_ck' => $this->pTra_ck,
            'pHang_ban' => $this->pHang_ban,
            'pTra_lai' => $this->pTra_lai,
            'pMa_nt' => trim($this->pMa_nt),
            'pDvt' => trim($this->pDvt),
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

    /**
     * SP tra 466 dong (ky 12/2026) -> gioi han 300 dong cho UI.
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
        return view('catalog::so.rpt.sorptf5bcpt06', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
