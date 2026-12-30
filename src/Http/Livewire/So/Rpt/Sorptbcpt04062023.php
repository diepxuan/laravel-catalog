<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptBCPT04;
use Illuminate\Contracts\View\View;

/**
 * Báo cáo doanh số theo bộ phận bán hàng (SORptBCPT04, menu 06.20.23)
 * + Báo cáo doanh số theo nhân viên bán hàng (menu 06.20.86).
 *
 * Giao diện SimbaERP (ảnh `sorptbcpt04-doanh-so-bo-phan-ban-hang-loc.webp`
 * + form gốc `frmSORptBCPT04.cs`):
 *   Mẫu báo cáo `1. Báo cáo doanh số theo bộ phận bán hàng`
 *   | Tiêu đề `BÁO CÁO DOANH SỐ THEO BỘ PHẬN BÁN HÀNG`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026) | Mã khách hàng | P loại KH1/2/3
 *   | Mã hợp đồng | Nhóm hợp đồng | Mã vật tư | Nhóm vật tư | Mã bộ phận
 *   | Mã NVKD | Hình thức TT | Mã kho | Mã lô | Mã SPCT
 *   | **Trừ [x] Hàng bán trả lại** | Mã ngoại tệ + radio VND/Ngoại tệ.
 *
 * SP `asSORptBCPT04` — **28 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pMa_kh,
 * @pMa_nhkh, @pMa_vt, @pMa_nhvt, @pMa_kho, @pMa_Bp, @pMa_Nvkd, @pMa_Hd,
 * @pMa_NhHd, @pMa_plvt1, @pMa_plvt2, @pMa_plvt3, @pkhuyen_mai, @pTra_ck,
 * @pHang_ban, @pTra_lai, @pMa_NT, @pMa_plkh1, @pMa_plkh2, @pMa_plkh3,
 * @pMa_httt, @pMa_TT, @pMa_vitri, @pMa_lo, @pType`.
 *
 * 🔑 `@pType NVARCHAR(3) = '02'` — `CASE @pType WHEN '02' THEN a.ma_nvkd ... ELSE a.ma_bp`
 *   → **`'02'` = theo nhân viên bán hàng** (menu 06.20.86, `sysReportInfo.par0='02'`);
 *   **`''` = theo bộ phận bán hàng** (menu 06.20.23, `par0=''`).
 *   Alias `Sorptbcpt04062086` override `pType = '02'`.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - 27 property để `null` → SP trả **0 dòng** (bug pattern) — `''` → **112 dòng**
 *     (`pType='02'`) / **184 dòng** (`pType=''`)
 *   - Thiếu Mẫu báo cáo / Tiêu đề / timer / checkbox "Hàng bán trả lại"
 *   - 26 label thô
 */
class Sorptbcpt04062023 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pMa_kho = '';

    public string $pMa_Bp = '';

    public string $pMa_Nvkd = '';

    public string $pMa_Hd = '';

    public string $pMa_NhHd = '';

    public string $pMa_plvt1 = '';

    public string $pMa_plvt2 = '';

    public string $pMa_plvt3 = '';

    public string $pkhuyen_mai = '';

    public string $pTra_ck = '';

    /** Hàng bán trả lại — checkbox `ChkHang_ban` (ảnh: tick sẵn). */
    public string $pHang_ban = '1';

    public string $pTra_lai = '';

    public string $pMa_NT = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    public string $pMa_httt = '';

    public string $pMa_TT = '';

    public string $pMa_vitri = '';

    public string $pMa_lo = '';

    /** '02' = theo NVKD (menu 06.20.86), '' = theo bộ phận (06.20.23). */
    public string $pType = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BÁO CÁO DOANH SỐ THEO BỘ PHẬN BÁN HÀNG';

    protected function spClass(): string
    {
        return AsSORptBCPT04::class;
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
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_nhkh' => trim($this->pMa_nhkh),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_Bp' => trim($this->pMa_Bp),
            'pMa_Nvkd' => trim($this->pMa_Nvkd),
            'pMa_Hd' => trim($this->pMa_Hd),
            'pMa_NhHd' => trim($this->pMa_NhHd),
            'pMa_plvt1' => trim($this->pMa_plvt1),
            'pMa_plvt2' => trim($this->pMa_plvt2),
            'pMa_plvt3' => trim($this->pMa_plvt3),
            'pkhuyen_mai' => trim($this->pkhuyen_mai),
            'pTra_ck' => trim($this->pTra_ck),
            'pHang_ban' => trim($this->pHang_ban),
            'pTra_lai' => trim($this->pTra_lai),
            'pMa_NT' => trim($this->pMa_NT),
            'pMa_plkh1' => trim($this->pMa_plkh1),
            'pMa_plkh2' => trim($this->pMa_plkh2),
            'pMa_plkh3' => trim($this->pMa_plkh3),
            'pMa_httt' => trim($this->pMa_httt),
            'pMa_TT' => trim($this->pMa_TT),
            'pMa_vitri' => trim($this->pMa_vitri),
            'pMa_lo' => trim($this->pMa_lo),
            'pType' => trim($this->pType),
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
        return view('catalog::so.rpt.sorptbcpt04062023', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
