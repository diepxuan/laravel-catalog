<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN05;
use Illuminate\Contracts\View\View;

/**
 * Biên bản đối chiếu công nợ — mẫu tổng hợp (ARRptBCCN05, menu 06.30.26 / 10.30.26).
 *
 * Giao diện SimbaERP (ảnh `arrptbccn05-bien-ban-doi-chieu-cong-no-tong-hop-loc.webp`
 * + form gốc `frmARRptBCCN05.cs`):
 *   Mẫu báo cáo `1. Biên bản đối chiếu công nợ - mẫu tổng hợp`
 *   | Tiêu đề `BIÊN BẢN ĐỐI CHIẾU CÔNG NỢ`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **Ngày đối chiếu** `25/12/2026` (`txtNgay_dc` — **UI-only**, xem dưới)
 *   | **Tài khoản** (`txtMa_Tk` → `pTk`) | **Mã khách hàng** (`2CUCHX` → `pMa_kh`)
 *   | Mã ngoại tệ + radio VND/Ngoại tệ.
 *
 * SP `asARRptBCCN05` — **6 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pTk, @pMa_kh,
 * @pMa_nt` = form gốc `LoadData()` (CompanyID, `txtNgay1`, `txtNgay2`,
 * `txtMa_Tk`, `txtMa_Kh`, `txtMa_Nt`).
 * 🔑 **`Ngày đối chiếu` KHÔNG phải tham số SP** — form gốc chỉ hiển thị/ghi vào
 *   tiêu đề báo cáo (Crystal `LoadDataToCry` cũng chỉ 6 tham số) → Portal giữ
 *   `pNgay_dc` **UI-only**.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - 6 property `?string = null` → SP trả **1 dòng rỗng**; `''` → **360 dòng**
 *   - thiếu Mẫu báo cáo / Tiêu đề / Ngày đối chiếu / timer
 *   - 5 label thô
 *
 * Dữ liệu thật (cty 001, kỳ 2026-12): `pTk=''`, `pMa_kh='2CUCHX'` → **2 dòng**
 * (header + tổng); `pMa_kh=''` → **360 dòng**.
 */
class Arrptbccn05063026 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Tài khoản — form gốc `txtMa_Tk`. */
    public string $pTk = '';

    /** Mã khách hàng — form gốc `txtMa_Kh`. */
    public string $pMa_kh = '';

    /** Mã ngoại tệ — form gốc `txtMa_Nt`. */
    public string $pMa_nt = '';

    /**
     * Ngày đối chiếu — form gốc `txtNgay_dc` (Label "Ngày đối chiếu").
     *
     * ⚠️ **UI-ONLY**: SP `asARRptBCCN05` chỉ có 6 tham số (không có ngày đối chiếu);
     * form gốc `LoadData()` và `LoadDataToCry()` cũng KHÔNG gửi — chỉ để in lên
     * tiêu đề biên bản.
     */
    public string $pNgay_dc = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BIÊN BẢN ĐỐI CHIẾU CÔNG NỢ';

    /** Radio VND / Ngoại tệ — chỉ UI (SO dùng `pMa_nt`). */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsARRptBCCN05::class;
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
            'pTk' => trim($this->pTk),
            'pMa_kh' => trim($this->pMa_kh),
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

        $this->pNgay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay2 = (string) ($timer['to'] ?? now()->toDateString());

        if ('' === $this->pNgay_dc) {
            $this->pNgay_dc = now()->toDateString();
        }
    }

    public function render(): View
    {
        return view('catalog::so.rpt.arrptbccn05063026', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
