<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsCORptGt03;
use Illuminate\Contracts\View\View;

/**
 * Bảng giá thành công trình (CORptGt03, menu 18.25.02 — alias 18.25.08 / 18.25.11).
 *
 * Giao diện SimbaERP (ảnh `corptgt03-bang-gia-thanh-cong-trinh-loc.webp`):
 *   Mẫu báo cáo `1. Bảng giá thành công trình`
 *   | Tiêu đề `BẢNG GIÁ THÀNH CÔNG TRÌNH`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **Tài khoản `154`** | Mã SPCT
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26): SP `asCORptGt03` nhận **`@pTk154`** nhưng wrapper
 * gửi 4/5 (thiếu `pTk154`), filter bind `wire:model="pTk"` (property không tồn tại).
 *
 * SP `asCORptGt03`: pMa_cty, pNgay1, pNgay2, pMa_spct, pTk154.
 * Nguồn: `cobgt` + `glct` + `colk` — `cobgt`/`colk` rỗng → **0 dòng**.
 */
class Corptgt03182502 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Tài khoản (pTk154) — mặc định 154 theo ảnh SimbaERP. */
    public string $pTk154 = '154';

    public string $pMa_SPCT = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG GIÁ THÀNH CÔNG TRÌNH';

    protected function spClass(): string
    {
        return AsCORptGt03::class;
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
            'pMa_SPCT' => trim($this->pMa_SPCT),
            'pTk154' => trim($this->pTk154),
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

    public function render(): View
    {
        return view('catalog::co.rpt.corptgt03182502', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
