<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Vch;

use Diepxuan\Simba\StoredProcedures\AsCAFilt1;
use Diepxuan\Simba\StoredProcedures\AsCAGetCT1;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 523 — CA: Báo có (CAVchCA3), menu 04.10.08 (type=1, active=1).
 *
 * Route: `ca.vch.cavchca3`.
 *
 * 🔑 RÀ SOÁT ẢNH `cavchca3-bao-co.webp` (SimbaERP 14.2): form gốc là **voucher
 * "Báo có"** (header Mã KH, Địa chỉ, Người giao dịch, Diễn giải, Tài khoản nợ
 * 11211, Ngày chứng từ, Số chứng từ, Ngày lập, Tỷ giá, Tiền VND; lưới chi tiết
 * TK / Tên TK / Ps có VND / Mã KH / Tên khách / Dư / Diễn giải).
 * → Component trước gọi `GlCt::getGLRptNKC03` (báo cáo NKC03 = menu 04.20.08)
 *   **SAI nghiệp vụ**. Nay port đúng voucher list.
 *
 * `sysVoucherInfo` CA3: `ph_table_name = CAPH1`, `ct_table_name = CACT1`,
 * menuid `04.10.08` → CA3 dùng chung CAPH1/CACT1 với CA1, phân biệt `ma_ct`.
 *
 * SP danh sách: `asCAFilt1` (**2 tham số** `@pKeyPh, @pKeyCt` — đoạn SQL WHERE)
 *   → cty 001, `ma_ct='CA3'`: **325 dòng** (25 cột header)
 * SP chi tiết: `asCAGetCT1` (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`)
 *   → 1 dòng (26 cột)
 *
 * `CaPh1`: CA3=325, CA1=78819 · `CaCt1`: CA3 có (CaCt3 = 0 vì CA3 dùng CaCt1).
 */
class Cavchca3 extends Component
{
    public const MA_CT = 'CA3';

    public string $pSearch = '';

    public string $pMa_kh = '';

    public ?string $selectedSttRec = null;

    public ?string $errorMessage = null;

    public function selectVoucher(string $sttRec): void
    {
        $this->selectedSttRec = $sttRec;
    }

    public function render(): View
    {
        $maCty = (string) \CatalogService::company()->id;

        try {
            $keyPh = ['ma_cty = \'' . $maCty . '\'', 'ma_ct = \'' . self::MA_CT . '\''];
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
            $this->errorMessage = 'Không tải được danh sách báo có: '.$e->getMessage();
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
                    'tk_cn' => $r->tk_cn ?? '',
                    'ten_tk' => $r->ten_tk ?? '',
                    'ma_kh' => $r->ma_kh ?? '',
                    'ten_kh' => $r->ten_kh ?? '',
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

        return view('catalog::ca.vch.cavchca3', [
            'items' => $items,
            'total' => $items->count(),
            'chiTiet' => $chiTiet,
            'selectedSttRec' => $this->selectedSttRec,
        ])->layout('catalog::layouts.app');
    }
}
