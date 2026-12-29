<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptLaiLoHopDong;
use Illuminate\Contracts\View\View;

/**
 * Task 459 — SO: Báo cáo lãi lỗ theo hợp đồng (SORptLaiLoHopDong).
 *
 * Menus (dùng chung DLL SORptLaiLo):
 *   06.20.47  so.rpt.sorptlailo062047  — Báo cáo lãi lỗ theo hợp đồng
 *   06.20.89  so.rpt.sorptlailo062089  — Báo cáo tổng hợp lãi lỗ theo hợp đồng
 *
 * SP: asSORptLaiLoHopDong (11 params) → 3 dòng (cty 001, kỳ 2026).
 * Cột: Stt_rec, ma_ct, So_ct, Ngay_ct, Dien_giai, Tk, Tk_du, Tien_nt, Tien,
 *      Ma_hd, Ten_hd, Ma_kh_hd, Ten_kh_hd, Ma_kh, Ten_kh, bold, has_sysmsg, dt_cp
 */
class Sorptlailo extends AbstractReport
{
    public string $pNgay1 = '';
    public string $pNgay2 = '';
    public string $pMa_hd = '';
    public string $pMa_kh = '';
    /** DS TK doanh thu — mặc định `511` (ảnh + SP `@pTk_DT='511'`). */
    public string $pTk_DT = '511';
    public string $pTkDu_DT = '';
    /** Phát sinh DT — mặc định `1` (Có) theo ảnh `rbDS_Co.Checked = true`. */
    public string $pPsNc_DT = '1';
    /** DS TK chi phí — mặc định `632` (ảnh + SP `@pTk_CP='632'`). */
    public string $pTk_CP = '632';
    public string $pTkDu_CP = '';
    /** Phát sinh CP — mặc định `0` (Nợ) theo ảnh `rbCP_No.Checked = true`. */
    public string $pPsNc_CP = '0';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BÁO CÁO LÃI LỖ THEO HỢP ĐỒNG';

    protected function spClass(): string
    {
        return AsSORptLaiLoHopDong::class;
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
            'pMa_hd' => $this->pMa_hd,
            'pMa_kh' => $this->pMa_kh,
            'pTk_DT' => $this->pTk_DT,
            'pTkDu_DT' => $this->pTkDu_DT,
            'pPsNc_DT' => (int) $this->pPsNc_DT,
            'pTk_CP' => $this->pTk_CP,
            'pTkDu_CP' => $this->pTkDu_CP,
            'pPsNc_CP' => (int) $this->pPsNc_CP,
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
        return view('catalog::so.rpt.sorptlailo', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
