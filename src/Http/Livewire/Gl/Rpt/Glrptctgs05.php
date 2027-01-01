<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptCTGS05;
use Illuminate\Contracts\View\View;

/**
 * Bảng kê chứng từ ghi sổ (GLRptCTGS05, menu 02.30.14).
 *
 * Giao diện SimbaERP (ảnh `glrptctgs05-bang-ke-chung-tu-ghi-so-loc.webp`
 * + form gốc `frmGLRptCTGS05.cs`):
 *   Mẫu báo cáo `1. Bảng kê chứng từ ghi sổ` | Tiêu đề `BẢNG KÊ CHỨNG TỪ`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **Chứng từ số → đến số** | **Ngày lô (tháng 12 + dải ngày)**
 *   | **Số lô → đến số** | **Tài khoản `331`** | **Tài khoản đ/ư**
 *   | Mã khách hàng | Nhóm KH | P.loại KH1/2/3 | Mã bộ phận | Mã phí | Mã hợp đồng
 *   | **Mã khế ước** | Mã SPCT | **Mã Ct** | **Diễn giải**
 *   | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * SP `asGLRptCTGS05` (24 tham số) — thứ tự khớp `LoadData()` form gốc.
 * Kỳ 2026-12 cty 001 với default ảnh (`ptk='331'`): **23 dòng / 29 cột**.
 * Trước đây component để `null` hết → 1 dòng.
 */
class Glrptctgs05 extends AbstractReport
{
    public string $pngay_ct1 = '';

    public string $pngay_ct2 = '';

    /** Ngày lô 1 (dải ngày lô). */
    public string $pngay_lo1 = '';

    /** Ngày lô 2. */
    public string $pngay_lo2 = '';

    /** Mã chứng từ (Mã Ct). */
    public string $pma_ct = '';

    /** Tài khoản (g.tk) — mặc định 331 theo ảnh. */
    public string $ptk = '331';

    /** Tài khoản đ/ư (g.tk_du). */
    public string $ptk_du = '';

    public string $pnhom_kh = '';

    public string $pma_plkh1 = '';

    public string $pma_plkh2 = '';

    public string $pma_plkh3 = '';

    public string $pma_kh = '';

    public string $pso_ct1 = '';

    public string $pso_ct2 = '';

    public string $pso_lo1 = '';

    public string $pso_lo2 = '';

    public string $pma_nt = '';

    public string $pma_hd = '';

    public string $pma_phi = '';

    public string $pdien_giai = '';

    public string $pma_bp = '';

    public string $pma_spct = '';

    /** Mã khế ước. */
    public string $pma_ku = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG KÊ CHỨNG TỪ';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsGLRptCTGS05::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pngay_ct1' => $this->pngay_ct1,
            'pngay_ct2' => $this->pngay_ct2,
            'pngay_lo1' => $this->pngay_lo1,
            'pngay_lo2' => $this->pngay_lo2,
            'pma_ct' => trim($this->pma_ct),
            'ptk' => trim($this->ptk),
            'ptk_du' => trim($this->ptk_du),
            'pnhom_kh' => trim($this->pnhom_kh),
            'pma_plkh1' => trim($this->pma_plkh1),
            'pma_plkh2' => trim($this->pma_plkh2),
            'pma_plkh3' => trim($this->pma_plkh3),
            'pma_kh' => trim($this->pma_kh),
            'pso_ct1' => trim($this->pso_ct1),
            'pso_ct2' => trim($this->pso_ct2),
            'pso_lo1' => trim($this->pso_lo1),
            'pso_lo2' => trim($this->pso_lo2),
            'pma_nt' => trim($this->pma_nt),
            'pma_hd' => trim($this->pma_hd),
            'pma_phi' => trim($this->pma_phi),
            'pdien_giai' => trim($this->pdien_giai),
            'pma_bp' => trim($this->pma_bp),
            'pma_spct' => trim($this->pma_spct),
            'pma_ku' => trim($this->pma_ku),
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $this->syncTimer();
    }

    /**
     * Dong bo ky bao cao tu bo chon ky (component.timer).
     * Đồng thời set Ngày lô mặc định trùng kỳ báo cáo.
     */
    private function syncTimer(): void
    {
        $timer = \CatalogService::timer();

        $this->pngay_ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pngay_ct2 = (string) ($timer['to'] ?? now()->toDateString());

        if ('' === $this->pngay_lo1) {
            $this->pngay_lo1 = $this->pngay_ct1;
        }
        if ('' === $this->pngay_lo2) {
            $this->pngay_lo2 = $this->pngay_ct2;
        }
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pma_nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptctgs05', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
