<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsCARptTMNH02;
use Illuminate\Contracts\View\View;

/**
 * Sổ tiền gửi ngân hàng (CARptTMNH02) — menu 04.20.05.
 *
 * Nguồn: sysReportInfo menuid=04.20.05, ma_mau=01, sp=asCARptTMNH02,
 *        rpt=CATMNH021.rpt. 5 tham số SP: pMa_Cty, pTk, pNgay1, pNgay2, pMaNt.
 *
 * Giao diện SimbaERP (frmCARptTMNH02):
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản | Mã ngoại tệ (radio VND/Ngoại tệ)
 */
class Carpttmnh02 extends AbstractReport
{
    /**
     * Task 617 — mac dinh TK 112 (tien gui ngan hang).
     *
     * Menu 04.20.05 "So tien gui ngan hang" (CARptTMNH02, SP asCARptTMNH02).
     * Truoc day dat '331' (cong no phai tra NCC) la sai nghiep vu: Sep chot
     * 331 = cong no, 111 = tien mat/ban hang thu tien, 112 = tien gui NH.
     * Kiem chung SP: pTk=112 -> 16 dong CA4 (Tk 11211 / doi ung 331);
     * pTk=331 -> 27 dong CA2/PO3 (cong no); pTk=111 -> 139 dong CA1
     * (quy tien mat).
     */
    public string $pTk = '112';

    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    public string $pMa_Nt = 'VND';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsCARptTMNH02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pTk' => trim($this->pTk),
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pMaNt' => trim($this->pMa_Nt),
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
        return view('catalog::ca.rpt.carpttmnh02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
