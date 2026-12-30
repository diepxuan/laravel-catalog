<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptBCPT03;
use Illuminate\Contracts\View\View;

/**
 * Task 054 — SO: Báo cáo chi tiết lãi lỗ theo mặt hàng (SORptBCPT03).
 *
 * 🔑 RÀ SOÁT ẢNH `sorptbcpt03-chi-tiet-lai-lo-mat-hang-loc.webp` + form gốc
 * `frmSORptBCPT03.cs` `LoadData()` (29 tham số):
 *   (CompanyID, txtNgay1, txtNgay2, txtMa_Kh, txtMa_NhKh, txtMa_vt, txtMa_nhvt,
 *    txtMa_kho, txtMa_Bp, txtMa_Nvkd, txtMa_hd, txtMa_nhhd, txtMa_plkh1..3,
 *    txtMa_plvt1..3, **ChkKhuyen_mai**, **ChkTra_ck**, **ChkHang_ban**,
 *    **ChkTra_lai**, txtMa_Nt, txtTk_BH, txtTK_QL, **chkNC_BH**, **chkNc_QL**,
 *    txtTK_CPBH_DU, txtTK_QKDN_DU).
 *
 * 🔑 BUG WRAPPER ĐÃ SỬA: `AsSORptBCPT03::call()` gửi **24 param**, SP 29 →
 * thiếu `pTkCP_QL`, `pPsNc_BH`, `pPsNc_QL`, `pTKCP_BH_DU`, `pTKCP_QL_DU`
 * (+ `callWithParams` đã đủ). Component payload chỉ gửi 24 → **thiếu 5**.
 *
 * Ảnh: Mẫu báo cáo | Tiêu đề ("BÁO CÁO CHI TIẾT LÃI LỖ THEO MẶT HÀNG") |
 * Kỳ báo cáo (tháng + 01/12→31/12) | Khách hàng | P.Loại 1/2/3 | Hợp đồng |
 * Nhóm hợp đồng | Mã vật tư | Nhóm vật tư | Mã kho | Mã bộ phận | Mã NVKD |
 * **TK CP bán hàng (641) + Nợ/Có** | TK DU | **TK CP QLDN (642) + Nợ/Có** |
 * TK DU | **Trừ: Hàng bán trả lại** (checkbox) | Mã ngoại tệ (VND/Ngoại tệ).
 */
class Sorptbcpt03062020 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    public ?string $pMa_kh = null;

    public ?string $pMa_nhkh = null;

    public ?string $pMa_vt = null;

    public ?string $pMa_nhvt = null;

    public ?string $pMa_kho = null;

    public ?string $pMa_bp = null;

    public ?string $pMa_nvkd = null;

    public ?string $pMa_hd = null;

    public ?string $pMa_nhhd = null;

    public ?string $pMa_plkh1 = null;

    public ?string $pMa_plkh2 = null;

    public ?string $pMa_plkh3 = null;

    public ?string $pMa_plvt1 = null;

    public ?string $pMa_plvt2 = null;

    public ?string $pMa_plvt3 = null;

    public ?string $pkhuyen_mai = null;

    public ?string $pTra_ck = null;

    public ?string $pHang_ban = null;

    public ?string $pTra_lai = null;

    public ?string $pMa_nt = null;

    public ?string $pTkCP_BH = null;

    public ?string $pTkCP_QL = null;

    public ?string $pPsNc_BH = null;

    public ?string $pPsNc_QL = null;

    public ?string $pTKCP_BH_DU = null;

    public ?string $pTKCP_QL_DU = null;

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BÁO CÁO CHI TIẾT LÃI LỖ THEO MẶT HÀNG';

    protected function initialiseFilters(): void
    {
        $this->pNgay1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay2 ??= now()->endOfMonth()->toDateString();
        $this->pTkCP_BH ??= '641';
        $this->pTkCP_QL ??= '642';
        $this->pMa_nt ??= 'VND';
    }
    protected function spClass(): string
    {
        return AsSORptBCPT03::class;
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
            'pMa_kh' => $this->pMa_kh,
            'pMa_nhkh' => $this->pMa_nhkh,
            'pMa_vt' => $this->pMa_vt,
            'pMa_nhvt' => $this->pMa_nhvt,
            'pMa_kho' => $this->pMa_kho,
            'pMa_bp' => $this->pMa_bp,
            'pMa_nvkd' => $this->pMa_nvkd,
            'pMa_hd' => $this->pMa_hd,
            'pMa_nhhd' => $this->pMa_nhhd,
            'pMa_plkh1' => $this->pMa_plkh1,
            'pMa_plkh2' => $this->pMa_plkh2,
            'pMa_plkh3' => $this->pMa_plkh3,
            'pMa_plvt1' => $this->pMa_plvt1,
            'pMa_plvt2' => $this->pMa_plvt2,
            'pMa_plvt3' => $this->pMa_plvt3,
            'pkhuyen_mai' => $this->pkhuyen_mai,
            'pTra_ck' => $this->pTra_ck,
            'pHang_ban' => $this->pHang_ban,
            'pTra_lai' => $this->pTra_lai,
            'pMa_nt' => $this->pMa_nt,
            'pTkCP_BH' => $this->pTkCP_BH,
            'pTkCP_QL' => $this->pTkCP_QL,
            'pPsNc_BH' => $this->pPsNc_BH,
            'pPsNc_QL' => $this->pPsNc_QL,
            'pTKCP_BH_DU' => $this->pTKCP_BH_DU,
            'pTKCP_QL_DU' => $this->pTKCP_QL_DU,
        ];
    }

    /**
     * Gioi han 300 dong (nhat quan cac report khac).
     */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }

    public function render(): View
    {
        return view('catalog::so.rpt.sorptbcpt03062020', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
