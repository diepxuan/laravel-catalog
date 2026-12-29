<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptBCPT06;
use Illuminate\Contracts\View\View;

/**
 * Task 460 — SO: Báo cáo bán hàng theo hai chỉ tiêu (SORptBCPT06), menu 06.20.26.
 *
 * SP: asSORptBCPT06 (25 params) → 7.205 dòng (cty 001, kỳ 2026).
 * Cột: ma_cty, bold, has_sysmsg, ma_group, ten_group, ma_detail, ten_detail,
 *      dvt, so_luong, tien_nt2, tien2, tien_ck, tien_ck_nt, ck_ds, ck_ds_nt,
 *      tien_sck, tien_sck_nt, tien_von_nt, tien_von
 */
class Sorptbcpt06 extends AbstractReport
{
    public string $pNgay1 = '';
    public string $pNgay2 = '';
    public string $pMa_kh = '';
    public string $pMa_nhkh = '';
    public string $pMa_plkh1 = '';
    public string $pMa_plkh2 = '';
    public string $pMa_plkh3 = '';
    public string $pMa_Bp = '';
    public string $pMa_nvkd = '';
    public string $pMa_hd = '';
    public string $pMa_nhhd = '';
    public string $pMa_plvt1 = '';
    public string $pMa_plvt2 = '';
    public string $pMa_plvt3 = '';
    public string $pMa_HTTT = '';
    public string $pMa_kho = '';
    public string $pMa_vt = '';
    public string $pMa_nhvt = '';
    public string $pHang_ban = '1';
    public string $pkhuyen_mai = '1';
    public string $pTra_ck = '1';
    public string $pTra_lai = '1';
    public string $pMa_NT = '';

    /** Radio chon loai tien: 'VND' hoac 'NT' (anh: (•) VND). */
    public string $pLoaiNt = 'VND';
    /** Nhom theo — mac dinh 'Ma_KH' (anh: Khach hang; form goc SelectedIndex=0). */
    public string $pGroup = 'Ma_KH';
    /** Chi tiet theo — mac dinh 'Ma_VT' (anh: Vat tu; form goc SelectedIndex=0). */
    public string $pDetail = 'Ma_VT';
    /** Tieu de bao cao — theo anh SimbaERP (chu HOA). */
    public string $pTieu_de = 'BÁO CÁO BÁN HÀNG THEO HAI CHỈ TIÊU';

    /** Mau bao cao (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    protected function spClass(): string
    {
        return AsSORptBCPT06::class;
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
            'pMa_kh' => $this->pMa_kh,
            'pMa_nhkh' => $this->pMa_nhkh,
            'pMa_plkh1' => $this->pMa_plkh1,
            'pMa_plkh2' => $this->pMa_plkh2,
            'pMa_plkh3' => $this->pMa_plkh3,
            'pMa_Bp' => $this->pMa_Bp,
            'pMa_nvkd' => $this->pMa_nvkd,
            'pMa_hd' => $this->pMa_hd,
            'pMa_nhhd' => $this->pMa_nhhd,
            'pMa_plvt1' => $this->pMa_plvt1,
            'pMa_plvt2' => $this->pMa_plvt2,
            'pMa_plvt3' => $this->pMa_plvt3,
            'pMa_HTTT' => $this->pMa_HTTT,
            'pMa_kho' => $this->pMa_kho,
            'pMa_vt' => $this->pMa_vt,
            'pMa_nhvt' => $this->pMa_nhvt,
            'pHang_ban' => (int) $this->pHang_ban,
            'pkhuyen_mai' => (int) $this->pkhuyen_mai,
            'pTra_ck' => (int) $this->pTra_ck,
            'pTra_lai' => (int) $this->pTra_lai,
            'pMa_NT' => $this->pMa_NT,
            'pGroup' => $this->pGroup,
            'pDetail' => $this->pDetail,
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
            $this->pMa_NT = 'VND';
        } elseif ('VND' === $this->pMa_NT) {
            $this->pMa_NT = '';
        }
    }

    public function render(): View
    {
        return view('catalog::so.rpt.sorptbcpt06', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
