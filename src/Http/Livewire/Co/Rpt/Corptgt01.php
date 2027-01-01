<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsCORptGt01;
use Illuminate\Contracts\View\View;

/**
 * Thẻ giá thành (CORptGt01, menu 18.20.05).
 *
 * Giao diện SimbaERP (ảnh `corptgt01-the-gia-thanh-loc.webp`):
 *   Mẫu báo cáo `1. Thẻ giá thành` | Tiêu đề `THẺ GIÁ THÀNH`
 *   | Kỳ báo cáo (Cả năm + 01/01/2026–31/12/2026)
 *   | **Tài khoản `154`** | Mã SPCT | **Chi tiết theo VT** (checkbox)
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26): SP `asCORptGt01` nhận `@pTk154` (6 tham số),
 * nhưng wrapper + component dùng `pTk` → SP báo
 * "`@pTk is not a parameter for procedure asCORptGt01`" nếu truyền pTk;
 * wrapper cũ lại **không gửi pTk154** (5/6 tham số) → không lọc được TK 154.
 *
 * SP `asCORptGt01`: pMa_cty, pNgay1, pNgay2, pMa_spct, pTk154, pCt_vt.
 */
class Corptgt01 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Tài khoản (pTk154) — mặc định 154 theo ảnh SimbaERP. */
    public string $pTk154 = '154';

    public string $pMa_SPCT = '';

    /** Chi tiết theo vật tư xuất dùng (bit) — 0/1. */
    public string $pCt_vt = '0';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'THẺ GIÁ THÀNH';

    protected function spClass(): string
    {
        return AsCORptGt01::class;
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
            'pMa_spct' => trim($this->pMa_SPCT),
            'pTk154' => trim($this->pTk154),
            'pCt_vt' => 1 === (int) $this->pCt_vt ? 1 : 0,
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
        return view('catalog::co.rpt.corptgt01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
