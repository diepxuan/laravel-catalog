<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Vch;

use Diepxuan\Simba\StoredProcedures\AsINFilt3;
use Diepxuan\Simba\StoredProcedures\AsINGetCt3;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 466 — IN: Phiếu xuất điều chuyển (INVchIN3), menu 14.10.08.
 *
 * Route: `in.vch.invchin3`.
 *
 * SP danh sách: `asINFilt3` (pKeyPh, pKeyCt — đoạn SQL WHERE) → **22.898 dòng**.
 * SP chi tiết:  `asINGetCt3` (pMa_cty, pStt_rec) → 43 dòng (2 tham số, KHÔNG có pStruct).
 */
class Invchin3 extends Component
{
    public const MA_CT = 'IN3';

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

            $rows = AsINFilt3::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => "ma_cty = '{$maCty}'",
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phiếu xuất điều chuyển: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => isset($item->ngay_ct) ? substr((string) $item->ngay_ct, 0, 10) : '',
            'ma_kh' => $item->ma_kh ?? '',
            'ten_kh' => $item->ten_kh ?? '',
            'dien_giai' => $item->dien_giai ?? '',
            't_so_luong' => $item->t_so_luong ?? 0,
            't_tien' => $item->t_tien ?? 0,
        ]);

        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                $chiTiet = collect(AsINGetCt3::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $sttRec,
                ]))->map(static fn ($r) => (object) [
                    'stt_rec0' => $r->stt_rec0 ?? '',
                    'ma_vt' => $r->ma_vt ?? '',
                    'ten_vt' => $r->ten_vt ?? '',
                    'dvt' => $r->dvt ?? '',
                    'so_luong' => $r->so_luong ?? 0,
                    'gia' => $r->gia ?? 0,
                    'tien' => $r->tien ?? 0,
                ])->slice(0, 300)->values();
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $total = $items->count();
        // Du lieu rat lon (22.898 dong) -> chi hien 300 dong dau (giu tong so).
        $items = $items->slice(0, 300)->values();

        return view('catalog::in.vch.invchin3', [
            'items' => $items,
            'total' => $total,
            'shown' => $items->count(),
            'chiTiet' => $chiTiet,
        ])->layout('catalog::layouts.app');
    }
}
