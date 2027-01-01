<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsCORptGt02;
use Illuminate\Contracts\View\View;

/**
 * Bảng tính giá thành sản phẩm (CORptGt02, menu 18.20.08).
 *
 * Giao diện SimbaERP (ảnh `corptgt02-bang-tinh-gia-thanh-san-pham-loc.webp`):
 *   Mẫu báo cáo `1. Bảng giá thành sản phẩm` | Tiêu đề `BẢNG GIÁ THÀNH SẢN PHẨM`
 *   | Kỳ báo cáo (Cả năm + 01/01/2026–31/12/2026)
 *   | **Tài khoản `154`** | Mã SPCT
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26): SP `asCORptGt02` nhận **`@pTk154`**, nhưng
 * wrapper + component không truyền (wrapper gửi 4/5), filter bind `wire:model="pTk"`
 * (property không tồn tại) → không lọc được tài khoản.
 *
 * SP `asCORptGt02`: pMa_cty, pNgay1, pNgay2, pMa_spct, pTk154.
 * Dữ liệu cty 001 kỳ 2026: **0 dòng** (cả `pTk154=''` và `'154'`).
 */
class Corptgt02 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Tài khoản (pTk154) — mặc định 154 theo ảnh SimbaERP. */
    public string $pTk154 = '154';

    public string $pMa_SPCT = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG GIÁ THÀNH SẢN PHẨM';

    protected function spClass(): string
    {
        return AsCORptGt02::class;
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
        return view('catalog::co.rpt.corptgt02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
