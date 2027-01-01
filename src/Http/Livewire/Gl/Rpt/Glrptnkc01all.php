<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC01;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC01All;
use Illuminate\Contracts\View\View;

/**
 * Sổ cái tài khoản (GLRptNKC01All, menu 02.25.02) — ảnh SimbaERP.
 *
 * Giao diện SimbaERP (frmGlRptNKC01All, tab "Sổ cái"):
 *   Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản | In đến bậc
 *   | Lên cho tk sổ cái (checkbox) | Đánh STT theo sổ NKC (checkbox)
 *   | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * 7 tham số theo wrapper: pMa_cty, Ngay_ct1, Ngay_ct2, pTk, pBac_tk, pTk_sc,
 * pMa_nt.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26): trước đây các property khởi tạo `null` →
 * SP `asGLRptNKC01All` trả **0 dòng** (`pTk = LIKE '' `). Truyền `''` mới ra
 * **59 dòng** (cty 001, kỳ 2026). Đã đổi mặc định sang `''`.
 */
class Glrptnkc01all extends AbstractReport
{
    public string $Ngay_ct1 = '';

    public string $Ngay_ct2 = '';

    /** Tài khoản — mặc định 331 theo ảnh SimbaERP. */
    public string $pTk = '331';

    /** In đến bậc — mặc định 9 theo ảnh SimbaERP. */
    public string $pBac_tk = '9';

    /** Lên tài khoản sổ cái (checkbox) — 0/1. */
    public string $pTk_sc = '0';

    public string $pMa_nt = '';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    /** Mẫu báo cáo (sysReportInfo: 01 = asGLRptNKC01, 02 = asGLRptNKC01All). */
    public string $pMau = '01';

    /** Đánh STT theo sổ NKC (chỉ dùng cho mẫu 01) — 0/1. */
    public string $pStt_dong_nkc = '0';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ CÁI';

    protected function spClass(): string
    {
        return '01' === $this->pMau ? AsGLRptNKC01::class : AsGLRptNKC01All::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        $maCty = (string) \CatalogService::company()->id;

        if ('01' === $this->pMau) {
            // Mau 01: asGLRptNKC01 — 6 tham so (khong co pBac_tk/pTk_sc).
            return [
                'pMa_Cty' => $maCty,
                'pNgay_Ct1' => $this->Ngay_ct1,
                'pNgay_Ct2' => $this->Ngay_ct2,
                'pTk' => trim($this->pTk),
                'pMa_Nt' => trim($this->pMa_nt),
                'pStt_dong_nkc' => (int) $this->pStt_dong_nkc,
            ];
        }

        // Mau 02: asGLRptNKC01All — 7 tham so.
        return [
            'pMa_cty' => $maCty,
            'Ngay_ct1' => $this->Ngay_ct1,
            'Ngay_ct2' => $this->Ngay_ct2,
            'pTk' => trim($this->pTk),
            'pBac_tk' => (int) $this->pBac_tk,
            'pTk_sc' => (int) $this->pTk_sc,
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

        $this->Ngay_ct1 = (string) ($timer['from'] ?? now()->startOfYear()->toDateString());
        $this->Ngay_ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_nt = '';
        }
    }


    /**
     * Cot hien thi theo MAU bao cao nguoi dung chon (sysReportResx).
     *
     * Mau 01 (asGLRptNKC01) = so cai chi tiet 1 TK (15 cot).
     * Mau 02 (asGLRptNKC01All) = so cai nhieu TK (8 cot: Tài khoản, Tên tài khoản,
     * Nợ ĐK, Có ĐK, Ps nợ, Ps có, Nợ CK, Có CK).
     */
    protected function configuredColumns(): array
    {
        [$menuId] = $this->reportMenuContext();

        return \Diepxuan\Catalog\Services\ReportColumnLabels::visibleColumns($menuId, $this->pMau);
    }

    /**
     * Label cot + dinh dang so theo MAU bao cao nguoi dung chon.
     *
     * @return array<string, string>
     */
    protected function columnLabelMap(): array
    {
        if (null !== $this->columnLabelMap) {
            return $this->columnLabelMap;
        }

        [$menuId] = $this->reportMenuContext();

        return $this->columnLabelMap = \Diepxuan\Catalog\Services\ReportColumnLabels::for($menuId, $this->pMau);
    }

    /**
     * Map format o theo MAU bao cao nguoi dung chon.
     *
     * @return array<string, string>
     */
    protected function columnFormatMap(): array
    {
        if (null !== $this->columnFormatMap) {
            return $this->columnFormatMap;
        }

        [$menuId] = $this->reportMenuContext();

        return $this->columnFormatMap = \Diepxuan\Catalog\Services\ReportColumnLabels::formats($menuId, $this->pMau);
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptnkc01all', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }

    /**
     * Gioi han 300 dong hien thi — mau 01 (asGLRptNKC01) tra **606 dong**
     * (tk 331) / 42.323 dong (tk rong) -> Livewire snapshot qua lon -> 500.
     */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }
}
