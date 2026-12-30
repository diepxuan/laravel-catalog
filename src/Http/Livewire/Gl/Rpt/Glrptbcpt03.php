<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCPT03;
use Illuminate\Contracts\View\View;

/**
 * GLRptBCPT03 (6 tham so) — Bang can doi phat sinh.
 */
/**
 * Task 289 — GL: Bảng cân đối kế toán theo kỳ (GLRptBCPT03).
 *
 * 🔑 RÀ SOÁT ẢNH `glrptbcpt03-bang-can-doi-ke-toan-theo-ky-loc.webp` +
 * form gốc `frmGLRptBCPT03.cs`: 5 field — Mẫu báo cáo | Tiêu đề ("BẢNG CÂN ĐỐI
 * KẾ TOÁN THEO THÁNG") | **Loại** (`cboLoai_bc`, mẫu "Theo tháng") |
 * **Từ tháng** (`txtMonth=1`) | **Số kỳ** (`txtSo_ky=1`).
 * Portal trước đây có thêm **`pGroup` KHÔNG tồn tại trong SP** (SP 6 tham số)
 * và **thiếu field Loại (`pLoai`)** → đã bỏ pGroup, thêm combo Loại.
 *
 * `LoadData()` = (ma_mau, CompanyID, `txtMonth`, `SystemInformations.FinancialYear`,
 * `txtSo_ky`, `cboLoai_bc.SelectedValue`) → SP `asGLRptBCPT03`
 * (`@pmau, @pma_cty, @pThang, @pNam, @pSo_ky, @pLoai`).
 */
class Glrptbcpt03 extends AbstractReport
{
    public ?string $pLoai = null;

    public ?string $pThang = null;

    public ?string $pNam = null;

    public ?string $pSo_ky = null;

    public ?string $pMau = null;

    /** Tiêu đề báo cáo (txtTieu_De). */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI KẾ TOÁN THEO THÁNG';

    protected function initialiseFilters(): void
    {
        $this->pMau ??= '01';
        $this->pThang ??= (string) now()->month;
        $this->pNam ??= (string) now()->year;
        $this->pSo_ky ??= '1';
        $this->pLoai ??= '1';
    }

    protected function spClass(): string
    {
        return AsGLRptBCPT03::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pLoai' => $this->pLoai,
            'pThang' => $this->pThang,
            'pNam' => $this->pNam,
            'pSo_ky' => $this->pSo_ky,
            'pMau' => $this->pMau,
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
        return view('catalog::gl.rpt.glrptbcpt03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
