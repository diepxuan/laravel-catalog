<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN04;
use Illuminate\Contracts\View\View;

/**
 * Bảng cân đối phát sinh công nợ một tài khoản / nhóm chỉ tiêu
 * (ARRptBCCN04, menu 06.20.10 — alias PO/CO).
 *
 * Giao diện SimbaERP (ảnh `arrptbccn04-bang-can-doi-phat-sinh-cong-no-mot-tai-khoan-loc.webp`):
 *   Mẫu báo cáo `1. Bảng cân đối phát sinh công nợ một tài khoản nhóm theo chi tiết`
 *   | Tiêu đề | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | Tài khoản | **Nhóm theo** (Khách hàng) | **Chi tiết theo** (Hợp đồng)
 *   | Mã hợp đồng | Mã khách hàng | P.Loại KH1/2/3 | Mã bộ phận | Mã SPCT
 *   | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26): filter bind `wire:model="pTk"`, `pNgay1`, `pNgay2`,
 * `pMa_kh` — component khai báo tên khác (`Tk`, `Ngay1`, `Ngay2`, `ma_kh`) →
 * **4 ô lọc vô dụng** (bug im lặng). Đã đổi view sang đúng tên property + thêm
 * các field còn thiếu theo ảnh.
 *
 * SP `asARRptBCCN04` (15 tham số): ma_cty, Ngay1, Ngay2, Tk (='131'),
 * pGroup (='MA_KH'), pDetail (='MA_SPCT'), ma_hd, ma_kh, ma_plkh1/2/3,
 * pMa_BP, pMa_NVKD, pMa_SPCT, ma_nt (='VND').
 * `@pGroup` = Ma_kh | Ma_hd | Ma_bp | Ma_spct · `@pDetail` = Ma_hd | Ma_bp | Ma_spct.
 */
class Arrptbccn04 extends AbstractReport
{
    public string $Ngay1 = '';

    public string $Ngay2 = '';

    /** Tài khoản — mặc định 131 (SP default). */
    public string $Tk = '131';

    /** Nhóm theo: MA_KH | MA_HD | MA_BP | MA_SPCT. */
    public string $pGroup = 'MA_KH';

    /** Chi tiết theo — mặc định `MA_HD` (Hợp đồng) theo ảnh SimbaERP. */
    public string $pDetail = 'MA_HD';

    public string $ma_hd = '';

    public string $ma_kh = '';

    public string $ma_plkh1 = '';

    public string $ma_plkh2 = '';

    public string $ma_plkh3 = '';

    public string $pMa_BP = '';

    public string $pMa_NVKD = '';

    public string $pMa_SPCT = '';

    public string $ma_nt = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ MỘT TÀI KHOẢN NHÓM THEO CHI TIẾT';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsARRptBCCN04::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'ma_cty' => (string) \CatalogService::company()->id,
            'Ngay1' => $this->Ngay1,
            'Ngay2' => $this->Ngay2,
            'Tk' => trim($this->Tk),
            'pGroup' => trim($this->pGroup),
            'pDetail' => trim($this->pDetail),
            'ma_hd' => trim($this->ma_hd),
            'ma_kh' => trim($this->ma_kh),
            'ma_plkh1' => trim($this->ma_plkh1),
            'ma_plkh2' => trim($this->ma_plkh2),
            'ma_plkh3' => trim($this->ma_plkh3),
            'pMa_BP' => trim($this->pMa_BP),
            'pMa_NVKD' => trim($this->pMa_NVKD),
            'pMa_SPCT' => trim($this->pMa_SPCT),
            'ma_nt' => trim($this->ma_nt),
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

        $this->Ngay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->Ngay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->ma_nt = '';
        }
    }

    /** Gioi han 300 dong — SP co the tra rat nhieu dong theo nhom. */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }

    public function render(): View
    {
        return view('catalog::so.rpt.arrptbccn04', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
