<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsCARptTMNH01;
use Illuminate\Contracts\View\View;

/**
 * Sổ quỹ tiền mặt (CARptTMNH01, menu 04.20.03 / 04.20.32).
 *
 * Giao diện SimbaERP (ảnh `carpttmnh01-so-quy-tien-mat-loc.webp` + form gốc
 * `frmCARptTMNH01.cs`):
 *   Mẫu báo cáo `1. Sổ quỹ tiền mặt` | Tiêu đề `SỔ QUỸ TIỀN MẶT`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
 *   | **Tài khoản `111`** | **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *   (menu 04.20.32 = **Sổ kế toán chi tiết quỹ tiền mặt** — cùng DLL/SP)
 *
 * SP `asCARptTMNH01` — **5 tham số**: `@pMa_Cty, @pTk, @pNgay_Ct1, @pNgay_ct2,
 * @pMa_Nt` (thứ tự: `pMa_Cty`, `pTk`, `pNgay_Ct1`, `pNgay_Ct2`, `pMa_Nt`).
 *
 * ⚠️ TRƯỚC ĐÂY component `Carpttmnh01` **KHÔNG kế thừa `AbstractReport`**
 *   (extends `Livewire\Component`, dùng `GlCt::getCARptTMNH01` + layout riêng,
 *   không có report-shell / chọn kỳ / timer) — đã port sang chuẩn
 *   `AbstractReport` giống `Carpttmnh02` (cùng module CA).
 *
 * Dữ liệu thật (cty 001, kỳ 2026-01, `pTk='111'`): **463 dòng / 22 cột**;
 * `pMa_Nt=''` → 463 dòng; `pNgay = null` → **3 dòng**.
 */
class Carpttmnh01 extends AbstractReport
{
    public string $pTk = '111';

    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pMa_Nt = 'VND';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ QUỸ TIỀN MẶT';

    protected function spClass(): string
    {
        return AsCARptTMNH01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pTk' => trim($this->pTk),
            'pNgay_Ct1' => $this->pNgay1,
            'pNgay_ct2' => $this->pNgay2,
            'pMa_Nt' => trim($this->pMa_Nt),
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
            $this->pMa_Nt = 'VND';
        } elseif ('VND' === $this->pMa_Nt) {
            $this->pMa_Nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::ca.rpt.carpttmnh01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
