<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTC01;
use Illuminate\Contracts\View\View;

/**
 * Bảng cân đối số phát sinh các tài khoản (GLRptBCTC01, menu 02.50.02).
 *
 * Giao diện SimbaERP (ảnh `glrptbctc01-bang-can-doi-so-phat-sinh-loc.webp`
 * + form gốc `frmGlRptBctc01.cs`):
 *   Mẫu báo cáo `1. Bảng cân đối phát sinh các tài khoản`
 *   | Tiêu đề `BẢNG CÂN ĐỐI SỐ PHÁT SINH`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **Tài khoản `331`** | **In đến bậc `9`**
 *   | **Lên cho tk sổ cái** (checkbox `pTk_sc`) | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * SP `asGLRptBCTC01` (7 tham số) — `@pTk` default `''`, `@pBac_tk INT = 9`,
 * `@pTk_sc BIT = 0` (`=1` thì `@TKSC=0` → chỉ lên TK sổ cái).
 * Default ảnh (pTk=331, pBac=9, pTk_sc=0) kỳ 2026-12: **2 dòng / 27 cột**.
 * `pTk=''` (bỏ trống) → **60 dòng**.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26): filter bind `pTk_sc` dạng text và `pMa_nt` — SP
 * nhận `@pTk_sc BIT`, component để `null` → phải truyền 0/1 (bool) rõ ràng.
 */
class Glrptbctc01 extends AbstractReport
{
    public string $Ngay_ct1 = '';

    public string $Ngay_ct2 = '';

    /** Tài khoản — mặc định 331 theo ảnh SimbaERP. */
    public string $pTk = '331';

    /** In đến bậc — mặc định 9 theo ảnh (SP default 9). */
    public string $pBac_tk = '9';

    /** Lên cho tk sổ cái (BIT) — checkbox theo ảnh. */
    public string $pTk_sc = '0';

    public string $pMa_nt = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI SỐ PHÁT SINH';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsGLRptBCTC01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'Ngay_ct1' => $this->Ngay_ct1,
            'Ngay_ct2' => $this->Ngay_ct2,
            'pTk' => trim($this->pTk),
            'pBac_tk' => (int) $this->pBac_tk,
            'pTk_sc' => '1' === $this->pTk_sc ? 1 : 0,
            'pMa_nt' => trim($this->pMa_nt),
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

        $this->Ngay_ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->Ngay_ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbctc01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
