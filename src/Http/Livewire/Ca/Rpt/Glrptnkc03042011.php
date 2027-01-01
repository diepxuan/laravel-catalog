<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC03;
use Illuminate\Contracts\View\View;

/**
 * Sổ nhật ký CHI tiền (GLRptNKC03) — menu 04.20.11.
 *
 * Nguồn: sysReportInfo menuid=04.20.11, ma_mau=01, sp=asGLRptNKC03,
 *        rpt=GLNKC032.rpt.
 *
 * SP asGLRptNKC03 = "Sổ nhật ký thu/chi tiền - Hình thức NKC", dùng CHUNG
 * cho cả thu và chi. Sự khác biệt nằm ở tham số:
 *   - @pTk_List   -> g.tk     (cột `tk_no` = TK NỢ)
 *   - @pTkdu_List -> g.tk_du  (cột `tk_co` = TK CÓ) — theo giao diện chi tiền
 *                               mặc định '111,112'
 *
 * Giao diện SimbaERP (frmGLRptNKC03, tab "Sổ nhật ký chi tiền"):
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Ds tài khoản nợ
 *   | Ds tài khoản có [111,112] | Mã bộ phận | Mã ngoại tệ (radio VND/Ngoại tệ)
 */
class Glrptnkc03042011 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    /** Tài khoản NỢ (g.tk -> cột `tk_no`). */
    public string $pTk_List = '';

    /** Tài khoản CÓ (g.tk_du -> cột `tk_co`) — theo ảnh chi tiền mặc định 111,112. */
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

    public function updatedPLoaiNt(string $value): void
    {
        // Chọn VND -> khoá ô mã ngoại tệ và đặt 'VND'.
        // Chọn Ngoại tệ -> mở ô để nhập mã (giữ nguyên nếu đã nhập).
        if ('VND' === $value) {
            $this->pMa_Nt = 'VND';
        } elseif ('VND' === $this->pMa_Nt) {
            $this->pMa_Nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::ca.rpt.glrptnkc03042011', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
