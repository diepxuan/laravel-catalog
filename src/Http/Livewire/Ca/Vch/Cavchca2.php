<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Vch;

use Diepxuan\Simba\StoredProcedures\AsCAFilt2;
use Diepxuan\Simba\StoredProcedures\AsCAGetCT2;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 525 — CA: Phiếu chi (CAVchCA2), menu 04.10.05 (type=1, active=1).
 *
 * Route: `ca.vch.cavchca2` (+ create/edit với `Cavchca2Edit`).
 *
 * 🔑 RÀ SOÁT ẢNH `cavchca2-phieu-chi.webp` (SimbaERP 14.2): form gốc là
 * **voucher "Phiếu chi"**:
 *   Header: Mã khách hàng (CCVINA), Địa chỉ, Người giao dịch, Diễn giải,
 *     **Tài khoản có (1111)**, Ngày chứng từ, Số chứng từ (PC00020), Ngày lập,
 *     Tỷ giá (VND, 1.00)
 *   Tab **Chi tiết**: TK (331), Tên tài khoản, **Ps nợ VND** (66 300 000),
 *     Mã KH, Tên khách, Dư, Diễn giải, B. phận, Phí, H. đồng, SPCT
 *   Tab **Thuế**; Tổng tiền / Thuế GTGT / Thanh toán
 *   Nút: Mới / In / VAT NK / Sửa / Xoá / Copy
 *
 * 🔑 SAI NGHIỆP VỤ trước đây: component gọi `GlCt::getGLRptNKC03` (**báo cáo**
 * NKC03 = menu 04.20.08). Nay đọc **`asCAFilt2`** (`pKeyPh/pKeyCt`, CA2 dùng
 * `CaPh2`/`CaCt2`) + chi tiết **`asCAGetCT2`**.
 *
 * Dữ liệu thật (cty 001): `CaPh2` CA2 = **2.390**; tháng 12/2026 = **1**;
 * năm 2026 = **46**.
 */
class Cavchca2 extends Component
{
    public const MA_CT = 'CA2';

    public string $pSearch = '';

    public string $pMa_kh = '';

    public ?string $selectedSttRec = null;

    public int $timerKey = 0;

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->timerKey = 1;
    }

    public function submit(): void
    {
        $this->timerKey++;
    }

    public function selectVoucher(string $sttRec): void
    {
        $this->selectedSttRec = $sttRec;
    }

    public function render(): View
    {
        $maCty = (string) \CatalogService::company()->id;

        try {
            $keyPh = [
                'ma_cty = \'' . $maCty . '\'',
                'ma_ct = \'' . self::MA_CT . '\'',
                "ngay_ct >= '" . \CatalogService::timerFrom() . "'",
                "ngay_ct <= '" . \CatalogService::timerTo() . "'",
            ];
            if ('' !== $this->pSearch) {
                $s = str_replace('\'', '\'\'', $this->pSearch);
                $keyPh[] = "(so_ct like N'%{$s}%' or ma_kh like N'%{$s}%' or dien_giai like N'%{$s}%')";
            }
            if ('' !== $this->pMa_kh) {
                $s = str_replace('\'', '\'\'', $this->pMa_kh);
                $keyPh[] = "ma_kh like N'{$s}%'";
            }

            $rows = AsCAFilt2::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => "ma_cty = '{$maCty}'",
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh sách phiếu chi: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => isset($item->ngay_ct) ? substr((string) $item->ngay_ct, 0, 10) : '',
            'ma_kh' => $item->ma_kh ?? '',
            'ten_kh' => $item->ten_kh ?? '',
            'dien_giai' => $item->dien_giai ?? '',
            'tk_co' => $item->tk_co ?? '',
            'ten_tk_co' => $item->ten_tk_co ?? '',
            'ma_nt' => $item->ma_nt ?? '',
            'ty_gia' => $item->ty_gia ?? 0,
            't_tien' => $item->t_tien ?? 0,
            't_thue' => $item->t_thue ?? 0,
            't_tt' => $item->t_tt ?? 0,
        ]);

        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                $chiTiet = collect(AsCAGetCT2::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $sttRec,
                    'pStruct' => '0',
                ]))->map(static fn ($r) => (object) [
                    'stt_rec0' => $r->stt_rec0 ?? '',
                    'tk' => $r->tk ?? '',
                    'ten_tk' => $r->ten_tk ?? '',
                    'ma_kh' => $r->ma_kh ?? '',
                    'ten_kh' => $r->ten_kh ?? '',
                    'ma_bp' => $r->ma_bp ?? '',
                    'ma_hd' => $r->ma_hd ?? '',
                    'ma_phi' => $r->ma_phi ?? '',
                    'ma_spct' => $r->ma_spct ?? '',
                    'dien_giai' => $r->dien_giai ?? '',
                    'ps_no' => $r->ps_no ?? 0,
                    'ps_co' => $r->ps_co ?? 0,
                    'ps_no_nt' => $r->ps_no_nt ?? 0,
                    'ps_co_nt' => $r->ps_co_nt ?? 0,
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('catalog::ca.vch.cavchca2', [
            'items' => $items,
            'total' => $items->count(),
            'chiTiet' => $chiTiet,
            'selectedSttRec' => $this->selectedSttRec,
        ])->layout('catalog::layouts.app');
    }
}
