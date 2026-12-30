<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptF5BCPT04CT;
use Illuminate\Contracts\View\View;

/**
 * Task 490 — GL: F5 Báo cáo kết quả hoạt động sản xuất kinh doanh theo kỳ -
 * chi tiết (GLRptF5BCPT04CT), menu 02.80.23.
 *
 * Route: `gl.rpt.glrptf5bcpt04ct` (khai báo tường minh qua MENU_ROUTE_OVERRIDES
 * — menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asGLRptF5BCPT04CT` — **7 tham số**: `@pMa_cty, @pNam, @pThang1,
 * @pThang2, @pTk, @pTk_du, @pNo_co`.
 *
 * 🔑 ĐẶC THÙ SP: WHERE dùng `dbo.Fn_InList(g.tk, @pTk) = 1` và
 * `dbo.Fn_InList(g.tk_du, @pTk_du) = 1` → **`@pTk`/`@pTk_du` rỗng ⇒ 0 dòng**;
 * phải truyền DANH SÁCH tài khoản (`'1111'` + `'131'`).
 * `@pNo_co = '1'` → lọc PS Nợ (nhiều dòng hơn); `'0'`/'' → nhánh PS Có.
 *
 * 🔑 Dữ liệu thật (cty 001, năm 2026):
 *   - `pTk='1111'`, `pTk_du='131'`, `pNo_co='0'`, tháng 1..12 → **2 dòng / 15 cột**
 *   - cùng đó `pNo_co='1'` → **3.893 dòng** (cap 300)
 *   - `pTk_du=''` → **0 dòng**; `pTk=''`/`pTk_du=''` → **0 dòng**
 *
 * Form gốc: menu `02.80.23` (`dllName = GLRptF5BCPT04CT`) — menu F5 drilldown,
 * KHÔNG có `frmGLRptF5BCPT04CT.cs` trong simba-docs (chỉ có DLL GLRptBCPT04).
 */
class Glrptf5bcpt04ct extends AbstractReport
{
    public int $pNam = 0;

    public int $pThang1 = 0;

    public int $pThang2 = 0;

    /** Danh sách tài khoản — SP `@pTk` (BẮT BUỘC không rỗng). */
    public string $ptk = '';

    /** Danh sách TK đối ứng — SP `@pTk_du` (BẮT BUỘC không rỗng). */
    public string $ptk_du = '';

    /** '1' = lấy PS Nợ; khác '1' = PS Có (SP `@pNo_co`). */
    public string $pno_co = '0';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BÁO CÁO KẾT QUẢ HOẠT ĐỘNG SẢN XUẤT KINH DOANH THEO KỲ - CHI TIẾT';

    protected function initialiseFilters(): void
    {
        $this->pNam = $this->pNam ?: (int) now()->year;
        $this->pThang1 = $this->pThang1 ?: 1;
        $this->pThang2 = $this->pThang2 ?: (int) now()->month;
    }

    protected function spClass(): string
    {
        return AsGLRptF5BCPT04CT::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNam' => $this->pNam,
            'pThang1' => $this->pThang1,
            'pThang2' => $this->pThang2,
            'pTk' => trim($this->ptk),
            'pTk_du' => trim($this->ptk_du),
            'pNo_co' => trim($this->pno_co),
        ];
    }

    /**
     * SP tra 3.893 dong -> gioi han 300 dong cho UI.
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
        return view('catalog::gl.rpt.glrptf5bcpt04ct', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
