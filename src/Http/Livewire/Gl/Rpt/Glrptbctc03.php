<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTC03;
use Illuminate\Contracts\View\View;

/**
 * Báo cáo kết quả hoạt động kinh doanh (GLRptBCTC03, menu 02.50.08).
 *
 * Giao diện SimbaERP (ảnh `glrptbctc03-bao-cao-kqhd-kinh-doanh-loc.webp`):
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo (tháng + dải ngày)
 *   | Kỳ trước (tháng + dải ngày) | Mã bộ phận | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26): `pQd_cdkt = null` → SP `asGLRptBCTC03` trả
 * **0 dòng** (doc cũ kết luận "0 dòng — không phải bug code"). Thực tế phải
 * truyền `syscompany.qd_cdkt` (cty 001 = '48'):
 *   qd='48' → 20 dòng · qd='200' → 23 dòng · qd=null/'' → **0 dòng**
 *
 * SP `asGLRptBCTC03` (10 tham số): pMa_Cty, pQd_cdkt, pNgay_Ct1, pNgay_Ct2,
 * pNgay_Ct01, pNgay_Ct02, pMau, pMa_bp, pMa_Nt, pDest.
 */
class Glrptbctc03 extends AbstractReport
{
    public string $pQd_cdkt = '';

    public string $pNgay_Ct1 = '';

    public string $pNgay_Ct2 = '';

    /** Đầu kỳ trước (01/01 năm trước) — ảnh: 01/01/2025. */
    public string $pNgay_Ct01 = '';

    /** Cuối kỳ trước (31/01 năm trước — theo tháng kỳ này). */
    public string $pNgay_Ct02 = '';

    public string $pMau = '01';

    public string $pMa_bp = '';

    public string $pMa_Nt = 'VND';

    public string $pDest = '';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BÁO CÁO KẾT QUẢ HOẠT ĐỘNG KINH DOANH';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsGLRptBCTC03::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pQd_cdkt' => $this->resolveQdCdkt(),
            'pNgay_Ct1' => $this->pNgay_Ct1,
            'pNgay_Ct2' => $this->pNgay_Ct2,
            'pNgay_Ct01' => $this->pNgay_Ct01,
            'pNgay_Ct02' => $this->pNgay_Ct02,
            'pMau' => $this->pMau,
            'pMa_bp' => $this->pMa_bp,
            'pMa_Nt' => $this->pMa_Nt,
            'pDest' => $this->pDest,
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $this->syncTimer();
    }

    /**
     * Dong bo ky bao cao + ky truoc tu bo chon ky (component.timer).
     */
    private function syncTimer(): void
    {
        $timer = \CatalogService::timer();

        $from = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $to = (string) ($timer['to'] ?? now()->toDateString());

        $this->pNgay_Ct1 = $from;
        $this->pNgay_Ct2 = $to;

        // Ky truoc: lui 1 nam, giu ngay/thang tuong ung.
        try {
            $this->pNgay_Ct01 = (new \DateTimeImmutable($from))->modify('-1 year')->format('Y-m-d');
            $this->pNgay_Ct02 = (new \DateTimeImmutable($to))->modify('-1 year')->format('Y-m-d');
        } catch (\Throwable) {
            $this->pNgay_Ct01 = '';
            $this->pNgay_Ct02 = '';
        }
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_Nt = 'VND';
        } elseif ('VND' === $this->pMa_Nt) {
            $this->pMa_Nt = '';
        }
    }

    /**
     * Quyet dinh che do ke toan: o nhap tay -> syscompany.qd_cdkt (cty 001 = '48').
     */
    private function resolveQdCdkt(): string
    {
        if ('' !== trim($this->pQd_cdkt)) {
            return trim($this->pQd_cdkt);
        }

        return (string) (\CatalogService::company()->qd_cdkt ?? '');
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbctc03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
