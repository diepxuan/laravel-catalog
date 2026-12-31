<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTC02;
use Illuminate\Contracts\View\View;

/**
 * Bảng cân đối kế toán (GLRptBCTC02, menu 02.50.05).
 *
 * Giao diện SimbaERP (frmGlRptBctc02, ảnh `glrptbctc02-...-loc.webp`):
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo (1 ngày cuối kỳ)
 *   | [ ] Chỉ lên cho các chỉ tiêu có số liệu
 *
 * ⚠️ pQd_cdkt: SimbaERP truyền `CompanyInformations.Qd_cdkt` = `syscompany.qd_cdkt`
 * (cty 001 = '48' → 94 dòng; cty 002 = '48'). Component cũ để `null` → SP rơi
 * về default '200' → ra **146 dòng** (sai chế độ kế toán).
 *
 * SP `asGLRptBCTC02` (6 tham số): pma_cty, pQd_cdkt, pNgay, pChiTieuCoSoLieu,
 * pMau, pDest.
 *
 *   pQd_cdkt='48'  → 94 dòng (ct=0) / 42 dòng (ct=1)
 *   pQd_cdkt='200' → 146 dòng (ct=0) / 39 dòng (ct=1)
 *   pQd_cdkt=''    → 0 dòng
 */
class Glrptbctc02 extends AbstractReport
{
    public string $pQd_cdkt = '';

    public string $pNgay = '';

    public string $pChiTieuCoSoLieu = '0';

    public string $pMau = '01';

    public string $pDest = '';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI KẾ TOÁN';

    protected function spClass(): string
    {
        return AsGLRptBCTC02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pQd_cdkt' => '' !== trim($this->pQd_cdkt)
                ? trim($this->pQd_cdkt)
                : (string) (\CatalogService::company()->qd_cdkt ?? ''),
            'pNgay' => $this->pNgay,
            'pChiTieuCoSoLieu' => 1 === (int) $this->pChiTieuCoSoLieu ? 1 : 0,
            'pMau' => $this->pMau,
            'pDest' => $this->pDest,
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $this->syncTimer();
    }

    /**
     * Dong bo ngay bao cao tu bo chon ky (component.timer) — bao cao chi dung
     * 1 ngay cuoi ky (theo frmGlRptBctc02: txtNgay1/cboKyBc bi an).
     */
    private function syncTimer(): void
    {
        $timer = \CatalogService::timer();

        $this->pNgay = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbctc02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
