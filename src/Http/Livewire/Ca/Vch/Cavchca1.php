<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Vch;

use Diepxuan\Simba\StoredProcedures\AsCAFilt1;
use Diepxuan\Simba\StoredProcedures\AsCAGetCT1;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 524 — CA: Phiếu thu (CAVchCA1), menu 04.10.02 (type=1, active=1).
 *
 * Route: `ca.vch.cavchca1` (+ create/edit auto-registered với `Cavchca1Edit`).
 *
 * 🔑 RÀ SOÁT ẢNH `cavchca1-phieu-thu.webp` + `cavchca1-tim-kiem.webp`
 * (SimbaERP 14.2): form gốc là **voucher "Phiếu thu"**:
 *   Header: Mã khách hàng, Địa chỉ, Người giao dịch, Diễn giải, Tài khoản nợ
 *     (1111), Ngày chứng từ, Số chứng từ, Ngày lập, Tỷ giá + VND, Tổng tiền
 *   Lưới "Chi tiết": Tk có, Tên tài khoản có, Ps có VND, Mã KH, Tên khách,
 *     Dư, Diễn giải, B. phận
 *   Nút: Mới / In / Sửa / Xoá / Copy; dialog "Tìm kiếm" (Chứng từ từ ngày→đến
 *     ngày, Chứng từ số, Số tiền từ→đến, Tài khoản nợ, Mã khách hàng, Người giao
 *     dịch, TK có, Mã bộ phận, Mã phí, Mã hợp đồng, Mã SPCT, Diễn giải).
 *
 * 🔑 SAI NGHIỆP VỤ trước đây: component gọi `GlCt::getGLRptNKC03` (**báo cáo**
 * nhật ký thu tiền = menu 04.20.08) → sai. Nay đọc **`asCAFilt1`**
 * (`pKeyPh/pKeyCt`) — danh sách CA1, và chi tiết **`asCAGetCT1`** (3 param).
 *        (`CaCt3` = 0 — CA1 dùng `CaCt1`.)
 *
 * Dữ liệu thật (cty 001): `CaPh1` CA1 = **78.819**; tháng 12/2026 = **122**;
 * năm 2026 = **4.082**.
 */
class Cavchca1 extends Component
{
    public const MA_CT = 'CA1';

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

            $rows = AsCAFilt1::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => "ma_cty = '{$maCty}'",
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh sách phiếu thu: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => isset($item->ngay_ct) ? substr((string) $item->ngay_ct, 0, 10) : '',
            'ma_kh' => $item->ma_kh ?? '',
            'ten_kh' => $item->ten_kh ?? '',
            'dien_giai' => $item->dien_giai ?? '',
            'tk_no' => $item->tk_no ?? '',
            'ten_tk_no' => $item->ten_tk_no ?? '',
            'ma_nt' => $item->ma_nt ?? '',
            'ty_gia' => $item->ty_gia ?? 0,
            't_tien' => $item->t_tien ?? 0,
            't_tien_nt' => $item->t_tien_nt ?? 0,
        ]);

        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                $chiTiet = collect(AsCAGetCT1::call([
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

        return view('catalog::ca.vch.cavchca1', [
            'items' => $items,
            'total' => $items->count(),
            'chiTiet' => $chiTiet,
            'selectedSttRec' => $this->selectedSttRec,
        ])->layout('catalog::layouts.app');
    }
}
