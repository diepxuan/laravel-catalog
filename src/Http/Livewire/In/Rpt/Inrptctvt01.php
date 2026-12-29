<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsINRptCTVT01;

/**
 * Task 105 — IN: Thẻ kho / Sổ chi tiết vật tư (INRptCTVT01).
 *
 * 2 menu cùng DLL nên route có suffix menuid (task 358):
 *   14.20.02 -> in.rpt.inrptctvt01142002  (Thẻ kho)
 *   14.20.29 -> in.rpt.inrptctvt01142029  (Sổ chi tiết vật tư)
 *
 * SP asINRptCTVT01 (10 tham so):
 *   @pMa_cty, @pNgay1, @pNgay2, @pMa_vt, @pMa_kho, @pMa_vitri,
 *   @pMau_bc (01=So chi tiet vat tu / 02=the kho), @pDVT, @pTK_vt, @pMa_nt
 *
 * LUU Y (da kiem chung SP definition):
 *   - WHERE dung dau '=' cho ma_vt va ma_kho -> BAT BUOC nhap ca 2,
 *     khong de trong (rong -> 0 dong).
 *   - pMau_bc: '01' = so chi tiet vat tu; '02' = the kho.
 */
class Inrptctvt01 extends AbstractReport
{
    public string $pNgay1 = '';
    public string $pNgay2 = '';
    public string $pMa_vt = '';
    public string $pMa_kho = '';
    public string $pMa_vitri = '';
    public string $pMau_bc = '02';
    public string $pDVT = '0';
    public string $pTK_vt = '';
    public string $pMa_nt = 'VND';

    protected function spClass(): string
    {
        return AsINRptCTVT01::class;
    }

    /**
     * @return array<string,mixed>
     */
    /** Mẫu báo cáo — form gốc `MyReportInfo.ma_mau`. */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ CHI TIẾT VẬT TƯ';

    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pMa_vt' => $this->pMa_vt,
            'pMa_kho' => $this->pMa_kho,
            'pMa_vitri' => $this->pMa_vitri,
            'pMau_bc' => $this->pMau_bc,
            'pDVT' => $this->pDVT,
            'pTK_vt' => $this->pTK_vt,
            'pMa_nt' => $this->pMa_nt,
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $timer = \CatalogService::timer();
        $this->pNgay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('catalog::in.rpt.inrptctvt01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
