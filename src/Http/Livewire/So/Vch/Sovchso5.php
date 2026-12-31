<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Vch;

use Diepxuan\Simba\StoredProcedures\AsSOGetCT5;
use Diepxuan\Simba\StoredProcedures\AsSoFilt5;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 507 — SO: Hoá đơn dịch vụ (SOVchSO5), menu 06.10.14 (type=1, active=1).
 *
 * Route: `so.vch.sovchso5`.
 *
 * SP danh sách: `asSoFilt5` (2 tham số `@pKeyPh, @pKeyCt` — đoạn SQL WHERE)
 *   → cty 001: **0 dòng** (`soct` chỉ có SO3=305890, SO4=6184; **không có SO5**)
 * SP chi tiết: `asSOGetCT5` (3 tham số `@pMa_cty, @pStt_rec, @pStruct`)
 *
 * Pattern `Sovchso4` (task 465, menu 06.10.11) — 2 bảng danh sách + chi tiết.
 */
class Sovchso5 extends Component
{
    public const MA_CT = 'SO5';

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

            $rows = AsSoFilt5::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => "ma_cty = '{$maCty}'",
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được hoá đơn dịch vụ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'ma_kh' => $item->ma_kh ?? '',
            'ten_kh' => $item->ten_kh ?? $item->ten_kh_vat ?? '',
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
                $chiTiet = collect(AsSOGetCT5::call([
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
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('catalog::so.vch.sovchso5', [
            'items' => $items,
            'total' => $items->count(),
            'chiTiet' => $chiTiet,
        ])->layout('catalog::layouts.app');
    }
}
