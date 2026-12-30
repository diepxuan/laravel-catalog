<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsPORptBCPT03;
use Illuminate\Contracts\View\View;

/**
 * Báo cáo mua hàng theo hai chỉ tiêu (PORptBCPT03, menu 08.20.04).
 *
 * Giao diện theo **form gốc** `frmPORptBCPT03.cs` (decompiled):
 *   Nhóm theo (cboNhom_Theo): Nhà cung cấp · Bộ phận · Hợp đồng
 *     · Hình thức thanh toán · Vật tư
 *   Chi tiết theo (cboChi_Tiet_Theo): Vật tư · Nhà cung cấp · Bộ phận
 *     · Hợp đồng · Hình thức thanh toán
 *   + Mã nhà CC · Mã nhóm NCC · P.loại NCC1/2/3 · Mã hợp đồng · Nhóm hợp đồng
 *     · Mã HTTT · **Mã ĐKTT** · Mã SPCT · Mã lô · Mã phí · Mã kho · Mã vật tư
 *     · Nhóm vật tư · P.loại VT1/2/3 · Mã ngoại tệ · checkbox "Hàng xuất trả
 *     lại nhà cung cấp"
 *
 * ⚠️ 2 BUG ĐÃ SỬA (2026-12-26):
 *   1. Wrapper `AsPORptBCPT03` gửi **25/26** tham số — **thiếu `pMa_tt`**
 *      (`@pMa_tt NVARCHAR(20)=''` trong SP).
 *   2. Filter bind `wire:model="pMa_DKTT"` — property **KHÔNG tồn tại**
 *      (`@pMa_DKTT` **không có** trong SP; form gốc có ô "Mã ĐKTT" nhưng SP
 *      nhận `@pMa_tt` — xem ghi chú).
 *
 * SP `asPORptBCPT03` (26 tham số), `@pGroup` = MA_KH|MA_BP|MA_HD|MA_HTTT|MA_VT,
 * `@pDetail` = MA_VT|MA_KH|MA_BP|MA_HD|MA_HTTT, `@pTra_lai` BIT=1.
 * Kỳ 2026 cty 001: **525 dòng** — trước đây doc ghi "0 dòng".
 */
class Porptbcpt03 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Nhóm theo: MA_KH | MA_BP | MA_HD | MA_HTTT | MA_VT (mặc định SP = MA_KH). */
    public string $pGroup = 'MA_KH';

    /** Chi tiết theo: MA_VT | MA_KH | MA_BP | MA_HD | MA_HTTT (SP = MA_VT). */
    public string $pDetail = 'MA_VT';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    public string $pMa_hd = '';

    public string $pMa_nhhd = '';

    public string $pMa_HTTT = '';

    /** Mã điều khoản thanh toán (`@pMa_tt` — form gốc label "Mã ĐKTT"). */
    public string $pMa_tt = '';

    public string $pMa_kho = '';

    public string $pMa_vitri = '';

    public string $pMa_lo = '';

    public string $pMa_phi = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pMa_plvt1 = '';

    public string $pMa_plvt2 = '';

    public string $pMa_plvt3 = '';

    public string $pMa_spct = '';

    /** Hàng xuất trả lại nhà cung cấp (BIT, SP default = 1). */
    public string $pTra_lai = '1';

    public string $pMa_Nt = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BÁO CÁO MUA HÀNG THEO HAI CHỈ TIÊU';

    protected function spClass(): string
    {
        return AsPORptBCPT03::class;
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
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_nhkh' => trim($this->pMa_nhkh),
            'pMa_plkh1' => trim($this->pMa_plkh1),
            'pMa_plkh2' => trim($this->pMa_plkh2),
            'pMa_plkh3' => trim($this->pMa_plkh3),
            'pMa_hd' => trim($this->pMa_hd),
            'pMa_nhhd' => trim($this->pMa_nhhd),
            'pMa_HTTT' => trim($this->pMa_HTTT),
            'pMa_tt' => trim($this->pMa_tt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_vitri' => trim($this->pMa_vitri),
            'pMa_lo' => trim($this->pMa_lo),
            'pMa_phi' => trim($this->pMa_phi),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pMa_plvt1' => trim($this->pMa_plvt1),
            'pMa_plvt2' => trim($this->pMa_plvt2),
            'pMa_plvt3' => trim($this->pMa_plvt3),
            'pMa_spct' => trim($this->pMa_spct),
            'pTra_lai' => '1' === $this->pTra_lai ? 1 : ('' === $this->pTra_lai ? null : 0),
            'pMa_Nt' => trim($this->pMa_Nt),
            'pGroup' => trim($this->pGroup),
            'pDetail' => trim($this->pDetail),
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

    /** Gioi han 300 dong — SP tra 525 dong qua lon cho snapshot. */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }

    public function render(): View
    {
        return view('catalog::po.rpt.porptbcpt03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
