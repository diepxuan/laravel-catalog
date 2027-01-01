<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC03;
use Illuminate\Contracts\View\View;

/**
 * Sổ nhật ký CHI tiền (GLRptNKC03, menu 02.25.11).
 *
 * Giao diện SimbaERP (frmGLRptNKC03, tab "Sổ nhật ký chi tiền"):
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Ds tài khoản nợ
 *   | Ds tài khoản có [111,112] | Mã bộ phận | Mã ngoại tệ (radio VND/Ngoại tệ)
 *
 * 7 tham số theo wrapper. Route có suffix 022511.
 *
 * ⚠️ đối chiếu SP (OBJECT_DEFINITION asGLRptNKC03):
 *   @pTk_List   -> g.tk    (cột ra `tk_no`) — theo giao diện là "Ds tài khoản nợ"
 *   @pTkdu_List -> g.tk_du (cột ra `tk_co`) — theo giao diện là "Ds tài khoản có"
 */
class Glrptnkc03022511 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    /** Mẫu báo cáo (sysReportInfo.ma_mau = '01'). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — hiển thị theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ NHẬT KÝ CHI TIỀN';

    /** Ds tài khoản nợ (g.tk). */
    public string $pTk_List = '';

    /** Ds tài khoản có (g.tk_du) — mặc định 111,112 theo ảnh gốc. */
    public string $pTkdu_List = '111,112';

    public string $pMa_Bp = '';

    public string $pMa_Nt = 'VND';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsGLRptNKC03::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pNgay_Ct1' => $this->pNgay1,
            'pNgay_Ct2' => $this->pNgay2,
            'pTk_List' => trim($this->pTk_List),
            'pTkdu_List' => trim($this->pTkdu_List),
            'pMa_Bp' => trim($this->pMa_Bp),
            'pMa_Nt' => trim($this->pMa_Nt),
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

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_Nt = 'VND';
        } elseif ('VND' === $this->pMa_Nt) {
            $this->pMa_Nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptnkc03022511', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
