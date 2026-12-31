<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Diepxuan\Simba\StoredProcedures\AsPOFilt6;
use Diepxuan\Simba\StoredProcedures\AsPOGetCT6;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 506 — PO: Hoá đơn mua dịch vụ (POVchPO6), menu 10.10.26 (type=1, active=1).
 *
 * Route: `po.vch.povchpo6` (auto-register — menuid suffix vì route name gắn).
 *
 * SP danh sách: `asPOFilt6` (**2 tham số** `@pKeyPh, @pKeyCt`) → cty 001:
 * **0 dòng** (bảng `poct` không có `ma_ct='PO6'`)
 * SP chi tiết: `asPOGetCT6` (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`)
 *
 * `poct` (cty 001): PO3=20167 · PO5=106 · PO4=238 · PO7=25 · PO1=2 → **PO6=0**.
 *
 * Cột (pattern `Povchpo5`, menu 10.10.23): stt_rec, ma_ct, ma_kh, ten_kh_vat,
 * so_hd, so_ct, ngay_ct, dien_giai, t_tien, t_thue, t_tt; chi tiết: stt_rec0,
 * ma_vt, ten_vt, dvt, so_luong, gia, tien, thue_gtgt.
 */
class Povchpo6 extends Component
{
    public const MA_CT = 'PO6';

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
                $keyPh[] = "(so_ct like N'%{$s}%' or so_hd like N'%{$s}%' or ma_kh like N'%{$s}%')";
            }
            if ('' !== $this->pMa_kh) {
                $s = str_replace('\'', '\'\'', $this->pMa_kh);
                $keyPh[] = "ma_kh like N'{$s}%'";
            }

            $rows = AsPOFilt6::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => "ma_cty = '{$maCty}'",
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được hóa đơn mua dịch vụ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'ma_kh' => $item->ma_kh ?? '',
            'ten_kh_vat' => $item->ten_kh_vat ?? $item->ten_kh ?? '',
            'so_hd' => $item->so_hd ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => isset($item->ngay_ct) ? substr((string) $item->ngay_ct, 0, 10) : '',
            'dien_giai' => $item->dien_giai ?? '',
            't_tien' => $item->t_tien ?? 0,
            't_thue' => $item->t_thue ?? 0,
            't_tt' => $item->t_tt ?? 0,
        ]);

        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                $chiTiet = collect(AsPOGetCT6::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $sttRec,
                    'pStruct' => '0',
                ]))->map(static fn ($r) => (object) [
                    'stt_rec0' => $r->stt_rec0 ?? '',
                    'ma_vt' => $r->ma_vt ?? '',
                    'ten_vt' => $r->ten_vt ?? '',
                    'dvt' => $r->dvt ?? '',
                    'so_luong' => $r->so_luong ?? 0,
                    'gia' => $r->gia ?? 0,
                    'tien' => $r->tien ?? 0,
                    'thue_gtgt' => $r->thue_gtgt ?? 0,
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('catalog::po.vch.povchpo6', [
            'items' => $items,
            'total' => $items->count(),
            'chiTiet' => $chiTiet,
        ])->layout('catalog::layouts.app');
    }
}
