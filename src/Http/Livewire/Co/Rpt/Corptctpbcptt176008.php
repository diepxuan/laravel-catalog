<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsCoRptKHCPTT;
use Illuminate\Contracts\View\View;

/**
 * Task 503 — CO: Bảng tính phân bổ chi phí trả trước (CoRptCTPBCPTT),
 * menu 17.60.08 (active=1, type=4).
 *
 * Route: `co.rpt.corptctpbcptt176008` (auto-register theo tên class có suffix
 * menuid — 2 menu `17.60.08` + `18.60.08` cùng DLL nên metadata gắn suffix).
 * — **menu active cuối cùng thiếu component báo cáo**.
 *
 * 🔑 PHÁT HIỆN: menu 17.60.08 active=1 đã có metadata route nhưng **chưa có
 * class Livewire** → route không đăng ký.
 *
 * SP `asCoRptKHCPTT` (sysReportInfo: mau 01) — **9 tham số**:
 * `@pMa_Cty, @pNgay1, @pNgay2, @pMa_bpsd, @pMa_cp, @pTk_pb, @pTk_cp,
 * @pMa_phi, @pMa_spct` — default SP: `@pMa_cp='CP03'`; các tham số '' → '%'.
 *
 * ⚠️ Form gốc `frmCoRptCTPBCPTT.LoadData()` chỉ gửi **4 giá trị** (CompanyID,
 * txtNgay1, txtNgay2, txtMa_bpsd) → dùng default SP cho 5 tham số còn lại.
 *
 * Dữ liệu thật (cty 001, kỳ 2026-12, pMa_bpsd='' → '%', pMa_cp='CP03'):
 * **0 dòng**.
 *
 * Ảnh: không có ảnh trong simba-docs → dựng form theo form gốc (Báo cáo |
 * Mã BPSD) + Kỳ báo cáo.
 *
 * Cột SELECT: ma_cptt, ten_cptt, tk_cptt, tk_cp, ngay_bdkh, so_ky, ng_gia,
 * pb_lk_dk, cl_dk, pb_tk, pb_lk_ck, cl_ck.
 */
class Corptctpbcptt176008 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    /** Mã BPSD (txtMa_bpsd) — form gốc. */
    public string $pMa_bpsd = '';

    /** 5 tham số SP còn lại (form gốc dùng default SP). */
    public string $pMa_cp = 'CP03';

    public string $pTk_pb = '';

    public string $pTk_cp = '';

    public string $pMa_phi = '';

    public string $pMa_spct = '';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BẢNG TÍNH PHÂN BỔ CHI PHÍ TRẢ TRƯỚC';

    protected function initialiseFilters(): void
    {
        $this->pNgay1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay2 ??= now()->endOfMonth()->toDateString();
    }

    protected function spClass(): string
    {
        return AsCoRptKHCPTT::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pMa_bpsd' => trim($this->pMa_bpsd),
            'pMa_cp' => trim($this->pMa_cp),
            'pTk_pb' => trim($this->pTk_pb),
            'pTk_cp' => trim($this->pTk_cp),
            'pMa_phi' => trim($this->pMa_phi),
            'pMa_spct' => trim($this->pMa_spct),
        ];
    }

    /**
     * Gioi han 300 dong (nhat quan cac report khac).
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
        return view('catalog::co.rpt.corptctpbcptt176008', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
