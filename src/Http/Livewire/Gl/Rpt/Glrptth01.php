<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptTH01;
use Illuminate\Contracts\View\View;

/**
 * Tổng hợp phát sinh nhóm theo chỉ tiêu (GLRptTH01, menu 02.25.29).
 *
 * Giao diện SimbaERP (frmGLRptTH01, ảnh `glrptth01-...-loc.webp`):
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Nhóm theo | Chứng từ số (đến số)
 *   | Tài khoản | Nợ có | Tài khoản đ/ư | Mã khách hàng | P.loại KH 1/2/3
 *   | Mã hợp đồng | Mã nhóm HĐ | Mã bộ phận | Mã phí | Mã SPCT | Mã lô
 *   | Mã chứng từ | Diễn giải | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26): SP `asGLRptTH01` có **23 tham số** nhưng wrapper
 * cũ chỉ gửi 19 (thiếu `pNo_co`, `pma_nhhd`, `pGroup`, `pBcNt`). Đã thêm vào
 * `AsGLRptTH01`. Nay chọn "Nhóm theo" thật sự đổi kết quả:
 *   pGroup=TK_DU → 13 dòng; MA_KH → 350; TK → 13; MA_KH+ptk331 → 39.
 */
class Glrptth01 extends AbstractReport
{
    public string $pngay_ct1 = '';

    public string $pngay_ct2 = '';

    public string $pma_ct = '';

    public string $ptk = '';

    public string $ptk_du = '';

    public string $pma_plkh1 = '';

    public string $pma_plkh2 = '';

    public string $pma_plkh3 = '';

    public string $pma_kh = '';

    public string $pso_ct1 = '';

    public string $pso_ct2 = '';

    /** Nợ/Có: '' = tất cả, '1' = chỉ nợ, '2' = chỉ có. */
    public string $pNo_co = '';

    public string $pma_nt = '';

    public string $pma_hd = '';

    public string $pma_nhhd = '';

    public string $pma_phi = '';

    public string $pdien_giai = '';

    public string $pma_bp = '';

    public string $pma_spct = '';

    public string $pma_lo = '';

    /** Nhóm theo (pGroup): TK_DU, MA_KH, TK, MA_BP, MA_HD, MA_PHI, MA_SPCT. */
    public string $pGroup = 'TK_DU';

    /** Loại tiền: '' = VND, '1' = Ngoại tệ. */
    public string $pBcNt = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'TỔNG HỢP PHÁT SINH NHÓM THEO CHỈ TIÊU';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsGLRptTH01::class;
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
            'pma_ct' => $this->pma_ct,
            'ptk' => $this->ptk,
            'ptk_du' => $this->ptk_du,
            'pma_plkh1' => $this->pma_plkh1,
            'pma_plkh2' => $this->pma_plkh2,
            'pma_plkh3' => $this->pma_plkh3,
            'pma_kh' => $this->pma_kh,
            'pso_ct1' => $this->pso_ct1,
            'pso_ct2' => $this->pso_ct2,
            'pNo_co' => $this->pNo_co,
            'pma_nt' => $this->pma_nt,
            'pma_hd' => $this->pma_hd,
            'pma_nhhd' => $this->pma_nhhd,
            'pma_phi' => $this->pma_phi,
            'pdien_giai' => $this->pdien_giai,
            'pma_bp' => $this->pma_bp,
            'pma_spct' => $this->pma_spct,
            'pma_lo' => $this->pma_lo,
            'pGroup' => $this->pGroup,
            'pBcNt' => $this->pBcNt,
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

        $this->pngay_ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pngay_ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pma_nt = '';
            $this->pBcNt = '';
        } else {
            $this->pBcNt = '1';
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptth01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
