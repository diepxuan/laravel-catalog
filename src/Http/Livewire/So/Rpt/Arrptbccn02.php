<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN02;
use Illuminate\Contracts\View\View;

/**
 * Task 009 — AR: Bảng cân đối phát sinh công nợ (ARRptBCCN02).
 *
 * 🔑 RÀ SOÁT ẢNH simba-docs (`arrptbccn02-bang-can-doi-phat-sinh-cong-no-loc.webp`):
 *   1. **Mẫu báo cáo** + **Tiêu đề** ("BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ MỘT TÀI KHOẢN")
 *      — component trước đây KHÔNG có 2 field này.
 *   2. **Kỳ báo cáo**: ảnh có ComboBox kỳ (tháng) + ngày 01/12/2026 → 31/12/2026
 *      — component trước chỉ có 2 ô ngày.
 *   3. Nhãn tiếng Việt: ảnh ghi "Tài khoản", "Mã khách hàng", "P Loại KH 1/2/3",
 *      "Thứ tự phân loại" (3 ô nhỏ), "Mã ngoại tệ" + radio VND/Ngoại tệ
 *      — component trước dùng **tên tham số thô** (pNgay1, pMa_kh, pSysMsg1/2…) và
 *      có **2 field `pSysMsg1`/`pSysMsg2` KHÔNG tồn tại trong SP** (SP 12 tham số).
 *
 * SP `asARRptBCCN02` — **12 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pTk,
 * @pMa_kh, @pMa_plkh1, @pMa_plkh2, @pMa_plkh3, @pMa_nt, @pGroup1, @pGroup2,
 * @pGroup3`. Default: `pTk='131'`, `pMa_nt='VND'`, `pGroup1/2/3='0'`.
 */
class Arrptbccn02 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    public ?string $pTk = null;

    public ?string $pMa_kh = null;

    public ?string $pMa_plkh1 = null;

    public ?string $pMa_plkh2 = null;

    public ?string $pMa_plkh3 = null;

    /** Mã ngoại tệ — radio VND/Ngoại tệ ở form gốc. */
    public ?string $pMa_nt = null;

    /** "Thứ tự phân loại" — 3 combo nhỏ 1/2/3. */
    public ?string $pGroup1 = null;

    public ?string $pGroup2 = null;

    public ?string $pGroup3 = null;

    /** Mẫu báo cáo (cboMau_bc). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo (txtTieu_De). */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ MỘT TÀI KHOẢN';

    protected function initialiseFilters(): void
    {
        $this->pNgay1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay2 ??= now()->endOfMonth()->toDateString();
        $this->pTk ??= '131';
        $this->pMa_nt ??= 'VND';
        $this->pGroup1 ??= '0';
        $this->pGroup2 ??= '0';
        $this->pGroup3 ??= '0';
    }


    protected function spClass(): string
    {
        return AsARRptBCCN02::class;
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
            'pTk' => $this->pTk,
            'pMa_kh' => $this->pMa_kh,
            'pMa_plkh1' => $this->pMa_plkh1,
            'pMa_plkh2' => $this->pMa_plkh2,
            'pMa_plkh3' => $this->pMa_plkh3,
            'pMa_nt' => $this->pMa_nt,
            'pGroup1' => $this->pGroup1,
            'pGroup2' => $this->pGroup2,
            'pGroup3' => $this->pGroup3,
        ];
    }

    /**
     * Gioi han 300 dong hien thi (nhat quan cac report khac).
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
        return view('catalog::so.rpt.arrptbccn02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
