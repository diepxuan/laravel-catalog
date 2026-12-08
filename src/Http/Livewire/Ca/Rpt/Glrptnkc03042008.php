<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC03;
use Illuminate\Contracts\View\View;

/**
 * Sổ nhật ký THU tiền (GLRptNKC03) — menu 04.20.08.
 *
 * Nguồn: sysReportInfo menuid=04.20.08, ma_mau=01, sp=asGLRptNKC03,
 *        rpt=GLNKC031.rpt.
 *
 * SP asGLRptNKC03 = "Sổ nhật ký thu/chi tiền - Hình thức NKC", dùng CHUNG
 * cho cả thu và chi. Sự khác biệt nằm ở tham số:
 *   - @pTk_List   -> g.tk     (tài khoản CÓ)  — mặc định '111,112'
 *   - @pTkdu_List -> g.tk_du  (tài khoản NỢ)
 *
 * Giao diện SimbaERP (frmGLRptNKC03, tab "Sổ nhật ký thu tiền"):
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Ds tài khoản nợ [111,112]
 *   | Ds tài khoản có | Mã bộ phận | Mã ngoại tệ (radio VND/Ngoại tệ)
 *
 * LƯU Ý: giao diện ghi "Ds tài khoản nợ = 111,112" nhưng SP lọc
 * @pTkdu_List vào g.tk_du (TK NỢ) — nên KHÔNG phải @pTk_List.
 * Đã đối chiếu SQL: @pTk_List -> g.tk (Có), @pTkdu_List -> g.tk_du (Nợ).
 */
class Glrptnkc03042008 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    /** Tài khoản NỢ (g.tk_du) — theo giao diện SimbaERP mặc định 111,112. */
    public string $pTk_List = '111,112';

    /** Tài khoản CÓ (g.tk). */
    public string $pTkdu_List = '';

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
        return view('catalog::ca.rpt.glrptnkc03042008', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
