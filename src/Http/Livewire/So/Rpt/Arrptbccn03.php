<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN03;

/**
 * ARRptBCCN03 — Tổng hợp số dư công nợ một tài khoản.
 *
 * Menus (dùng chung 1 DLL ARRptBCCN03):
 *   06.30.23 SO  so.rpt.arrptbccn03063023
 *   06.30.44 SO  so.rpt.arrptbccn03063044  (dư đầu)
 *   06.30.47 SO  so.rpt.arrptbccn03063047  (dư cuối)
 *   10.30.20 PO  po.rpt.arrptbccn03103020
 *   10.30.44 PO  po.rpt.arrptbccn03103044  (dư đầu)
 *   10.30.47 PO  po.rpt.arrptbccn03103047  (dư cuối)
 *
 * SP asARRptBCCN03 (9 params) → 434 dòng (cty 001, kỳ 2026).
 * LUU Y: SP dùng chung SQL động — truyền đủ 9 tham số (kể cả rỗng '').
 */
class Arrptbccn03 extends AbstractReport
{
    public string $pNgay1 = '';
    public string $pNgay2 = '';
    /** Tai khoan cong no — anh SimbaERP: 131. */
    public string $Tk = '131';
    public string $ma_kh = '';
    public string $ma_plkh1 = '';
    public string $ma_plkh2 = '';
    public string $ma_plkh3 = '';
    public string $ma_nt = 'VND';

    /** Radio chon loai tien: 'VND' hoac 'NT' (anh: (•) VND). */
    public string $pLoaiNt = 'VND';

    /** Mau bao cao (sysReportInfo.ma_mau): 01 tong hop, 02 du dau, 03 du cuoi. */
    public ?string $pMau = '01';

    /** Tieu de bao cao — theo anh SimbaERP. */
    public string $pTieu_de = 'TỔNG HỢP SỐ DƯ CÔNG NỢ MỘT TÀI KHOẢN';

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
            $this->ma_nt = 'VND';
        } elseif ('VND' === $this->ma_nt) {
            $this->ma_nt = '';
        }
    }

    protected function spClass(): string
    {
        return AsARRptBCCN03::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'ma_cty' => (string) \CatalogService::company()->id,
            'Ngay1' => $this->pNgay1,
            'Ngay2' => $this->pNgay2,
            'Tk' => (string) $this->Tk,
            'ma_kh' => (string) $this->ma_kh,
            'ma_plkh1' => (string) $this->ma_plkh1,
            'ma_plkh2' => (string) $this->ma_plkh2,
            'ma_plkh3' => (string) $this->ma_plkh3,
            'ma_nt' => (string) $this->ma_nt,
        ];
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('catalog::so.rpt.arrptbccn03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
