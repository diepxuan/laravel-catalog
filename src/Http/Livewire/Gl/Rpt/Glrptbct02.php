<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT02;
use Illuminate\Contracts\View\View;

/**
 * Task 293 — GL: Bảng kê hoá đơn, chứng từ hàng hoá, dịch vụ bán ra (GLRptBCT02).
 *
 * 🔑 RÀ SOÁT ẢNH `glrptbct02-bang-ke-hoa-don-ban-ra-loc.webp` + form gốc
 * `frmGLRptBCT02.cs`:
 *   1. **Thiếu Mẫu báo cáo + Tiêu đề** ("BẢNG KÊ HOÁ ĐƠN, CHỨNG TỪ HÀNG HOÁ,
 *      DỊCH VỤ BÁN RA").
 *   2. Ảnh: **Kỳ báo cáo** (tháng + 01/12→31/12), **Thuế suất** (0.00),
 *      **Tài khoản thuế** (331), **Tài khoản đ/ư**, **Mã bộ phận**.
 *      — component trước: `pTk` (nhãn "Tài khoản") + `pThue_suat` default **10**
 *      (ảnh: **0.00**) và **thiếu `Mã bộ phận`** trên form (SP cũng không có).
 *   3. ⚠️ `frmGLRptBCT02.LoadData()` gửi **8 giá trị** (CompanyID, txtNgay1,
 *      txtNgay2, txtThue_suat, txtTk, txtTk_Du, **txtMa_Bp**,
 *      **cboMau_bc.SelectedIndex**) nhưng SP `asGLRptBCT02` chỉ **6 tham số**
 *      (`@pMa_cty, @pNgay1, @pNgay2, @pThue_suat, @pTk, @pTk_du`) → form .NET
 *      cũng lỗi "too many arguments". Portal giữ đúng 6 tham số SP thật.
 */
class Glrptbct02 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    /** Thuế suất — ảnh: 0.00 (form gốc txtThue_suat numeric). */
    public ?int $pThue_suat = 0;

    /** Tài khoản thuế — ảnh: 331. */
    public string $pTk = '331';

    public string $pTk_du = '';

    /** Mẫu báo cáo (cboMau_bc). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo (txtTieu_De). */
    public string $pTieu_de = 'BẢNG KÊ HOÁ ĐƠN, CHỨNG TỪ HÀNG HOÁ, DỊCH VỤ BÁN RA';

    protected function initialiseFilters(): void
    {
        $this->pNgay1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay2 ??= now()->endOfMonth()->toDateString();
    }

    protected function spClass(): string
    {
        return AsGLRptBCT02::class;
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
            'pThue_suat' => $this->pThue_suat,
            'pTk' => trim($this->pTk),
            'pTk_du' => trim($this->pTk_du),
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
        return view('catalog::gl.rpt.glrptbct02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
