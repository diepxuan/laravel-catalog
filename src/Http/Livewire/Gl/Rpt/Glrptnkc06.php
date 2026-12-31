<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC06;
use Illuminate\Contracts\View\View;

/**
 * Sổ chi tiết tài khoản (GLRptNKC06, menu 02.25.20).
 *
 * Giao diện SimbaERP (ảnh `glrptnkc06-so-chi-tiet-tai-khoan-loc.webp`):
 *   Mẫu báo cáo `1. Sổ chi tiết tài khoản` | Tiêu đề `SỔ CHI TIẾT TÀI KHOẢN`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026) | Tài khoản
 *   | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * SP `asGLRptNKC06` (5 tham số): pMa_cty, pNgay_ct1, pNgay_ct2, pTk, pMa_Nt.
 * ⚠️ SP rất chậm khi `pTk` rỗng / không lọc (~4m47s) — với `pTk='111'` kỳ
 * 2026-12 chỉ 1,2s (139 dòng) → cần hướng dẫn nhập tài khoản.
 */
class Glrptnkc06 extends AbstractReport
{
    public string $pNgay_ct1 = '';

    public string $pNgay_ct2 = '';

    public string $pTk = '';

    public string $pMa_Nt = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ CHI TIẾT TÀI KHOẢN';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsGLRptNKC06::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay_ct1' => $this->pNgay_ct1,
            'pNgay_ct2' => $this->pNgay_ct2,
            'pTk' => trim($this->pTk),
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

        $this->pNgay_ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay_ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_Nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptnkc06', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
