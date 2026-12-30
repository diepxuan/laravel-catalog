<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptF5BCTC03CT;
use Illuminate\Contracts\View\View;

/**
 * Task 310 — GL: F5 Kết quả hoạt động sản xuất kinh doanh / lưu chuyển tiền tệ
 * - chi tiết (GLRptF5BCTC03CT), menu 02.80.32.
 *
 * Route: `gl.rpt.glrptf5bctc03ct` (khai báo tường minh qua MENU_ROUTE_OVERRIDES
 * — menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asGLRptF5BCTC03CT` — **6 tham số**: `@pMa_cty, @pTk, @pTk_du, @pNo_co,
 * @pNgay1, @pNgay2` (chú thích SP: `@pTk` — **danh sách tài khoản**,
 * `@pTk_du` — **danh sách tài khoản đối ứng**, `@pNo_co` — `'1'` lấy PS Nợ,
 * khác `'1'` lấy PS Có).
 *
 * 🔑 BUG / ĐẶC THÙ SP: WHERE dùng `dbo.Fn_InList(g.tk, @pTk) = 1` và
 * `dbo.Fn_InList(g.tk_du, @pTk_du) = 1`.
 * `Fn_InList(@cItem, @strList)`: nếu `@cItem=''` → 1, nhưng nếu **`@strList=''`**
 * thì vòng while không match → **0** → **`@pTk`/`@pTk_du` rỗng ⇒ 0 dòng**.
 * Phải truyền **danh sách tài khoản** (vd `'1111'` + `'131'`) → **121 dòng**.
 *
 * 🔑 Dữ liệu thật (cty 001):
 *   - `pTk='1111'`, `pTk_du='131'`, kỳ 2026-12 → **121 dòng / 15 cột**
 *   - cùng đó, kỳ 2026-01..12 → **3.900 dòng** (cap 300)
 *   - `pTk=''`/`pTk_du=''` → **0 dòng** (bất kể kỳ)
 *
 * Form gốc: `frmGLRptF5BCTC03CT : frmDrilldownReport` (drilldown, không form lọc).
 */
class Glrptf5bctc03ct extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    /** Danh sách tài khoản — SP `@pTk` (BẮT BUỘC không rỗng). */
    public string $ptk = '';

    /** Danh sách tài khoản đối ứng — SP `@pTk_du` (BẮT BUỘC không rỗng). */
    public string $ptk_du = '';

    /** '1' = lấy PS Nợ; khác '1' = lấy PS Có (SP `@pNo_co`). */
    public string $pno_co = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'KẾT QUẢ HOẠT ĐỘNG SẢN XUẤT KINH DOANH / LƯU CHUYỂN TIỀN TỆ - CHI TIẾT';

    protected function spClass(): string
    {
        return AsGLRptF5BCTC03CT::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pTk' => trim($this->ptk),
            'pTk_du' => trim($this->ptk_du),
            'pNo_co' => trim($this->pno_co),
            'pNgay1' => $this->pngay1,
            'pNgay2' => $this->pngay2,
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
     * SP tra 3.900 dong (ca nam 2026) -> gioi han 300 dong cho UI.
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
        return view('catalog::gl.rpt.glrptf5bctc03ct', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
