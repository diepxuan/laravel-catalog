<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptF5THX02;
use Illuminate\Contracts\View\View;

/**
 * Task 493 — IN: F5 Tổng hợp hàng xuất kho hai chỉ tiêu (INRptF5THX02),
 * menu 14.80.20.
 *
 * Route: `in.rpt.inrptf5thx02` (khai báo tường minh qua MENU_ROUTE_OVERRIDES —
 * menu F5 có `type=''` nên KHÔNG tự sinh route).
 *
 * SP `asINRptF5THX02` — **25 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pCtu1,
 * @pCtu2, @pLoai_px, @pGroup, @pDetail, @pMa_kh, @pMa_nhkh, @pMa_Hd,
 * @pMa_dangnx, @pMa_kho, @pMa_khon, @pMa_vitri, @pMa_vt, @pNhom_VT, @pTK_VT,
 * @pMa_spct, @pMa_bp, @pPSDC, @pMa_NT, @pTk_Du, @pNgoai_te, @pLoai_gd`.
 *
 * 🔑 **BUG TIỀM ẨN `@pLoai_gd`**: SP có
 *     `IF @pLoai_gd = '0' SET @pLoai_gd = '%'`
 *   và WHERE `s.ma_gd LIKE @pLoai_gd`. Nếu truyền `''` → LIKE `''` → **0 dòng**
 *   (SP KHÔNG set `''` → `'%'`). Phải truyền **`'0'`** (mặc định SP) hoặc `'%'`.
 *   → `pLoai_gd = ''` ⇒ **0 dòng**; `'0'` ⇒ **2802 dòng / 33 cột**.
 *
 * 🔑 `@pPSDC` — comment SP: `0: khong tinh ps dieu chuyen; 1: co tinh`.
 * 🔑 `@pNgoai_te` — comment SP: `0: dong tien hoach toan / 1: ngoai te`.
 *
 * Dữ liệu thật (cty 001):
 *   - `pLoai_gd='0'`, kỳ 2026-12 → **2802 dòng / 33 cột**
 *   - `pLoai_gd='0'`, kỳ 2026-01..12 → **52.271 dòng** (cap 300)
 *   - `pLoai_gd=''` → **0 dòng**
 *
 * Form gốc: menu `14.80.20` (`dllName = INRptF5THX02`) — không có DLL trong
 * simba-docs → menu F5 drilldown, filter dựng từ 25 tham số SP.
 */
class Inrptf5thx02 extends AbstractReport
{
    public string $pngay1 = '';

    public string $pngay2 = '';

    public string $pCtu1 = '';

    public string $pCtu2 = '';

    public string $pLoai_px = '';

    public string $pGroup = 'MA_KH';

    public string $pDetail = 'MA_VT';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_Hd = '';

    public string $pMa_dangnx = '';

    public string $pMa_kho = '';

    public string $pMa_khon = '';

    public string $pMa_vitri = '';

    public string $pMa_vt = '';

    public string $pNhom_VT = '';

    public string $pTK_VT = '';

    public string $pMa_spct = '';

    public string $pMa_bp = '';

    /** 0: khong tinh ps dieu chuyen; 1: co tinh (comment SP). */
    public string $pPSDC = '';

    public string $pMa_NT = '';

    public string $pTk_Du = '';

    /** 0: dong tien hoach toan / 1: ngoai te (comment SP). */
    public string $pNgoai_te = '';

    /** '0' → SP đổi thành '%' (lấy tất cả); '' → LIKE '' → 0 dòng. */
    public string $pLoai_gd = '0';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'TỔNG HỢP HÀNG XUẤT KHO HAI CHỈ TIÊU';

    protected function spClass(): string
    {
        return AsINRptF5THX02::class;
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
            'pCtu1' => trim($this->pCtu1),
            'pCtu2' => trim($this->pCtu2),
            'pLoai_px' => trim($this->pLoai_px),
            'pGroup' => trim($this->pGroup),
            'pDetail' => trim($this->pDetail),
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_nhkh' => trim($this->pMa_nhkh),
            'pMa_Hd' => trim($this->pMa_Hd),
            'pMa_dangnx' => trim($this->pMa_dangnx),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_khon' => trim($this->pMa_khon),
            'pMa_vitri' => trim($this->pMa_vitri),
            'pMa_vt' => trim($this->pMa_vt),
            'pNhom_VT' => trim($this->pNhom_VT),
            'pTK_VT' => trim($this->pTK_VT),
            'pMa_spct' => trim($this->pMa_spct),
            'pMa_bp' => trim($this->pMa_bp),
            'pPSDC' => trim($this->pPSDC),
            'pMa_NT' => trim($this->pMa_NT),
            'pTk_Du' => trim($this->pTk_Du),
            'pNgoai_te' => trim($this->pNgoai_te),
            'pLoai_gd' => trim($this->pLoai_gd),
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
     * SP tra 52.271 dong (ca nam 2026) -> gioi han 300 dong cho UI.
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
        return view('catalog::in.rpt.inrptf5thx02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
