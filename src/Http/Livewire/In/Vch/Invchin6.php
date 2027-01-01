<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Vch;

use Diepxuan\Simba\StoredProcedures\AsINFilt6;
use Diepxuan\Simba\StoredProcedures\AsINGetCT6D;
use Diepxuan\Simba\StoredProcedures\AsINGetCT6M;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 104 — IN: Phiếu tháo dỡ lắp ráp (INVchIN6), menu 14.10.14.
 *
 * Route: `in.vch.invchin6` (tự sinh từ `In/Vch/Invchin6.php` — menu active,
 * `type = 1`).
 *
 * SP danh sách: `asINFilt6` — **3 tham số** `@pKeyPh, @pKeyCtM, @pKeyCtD`
 * (KHÁC `asINFilt1/2/3/5` chỉ có 2 tham số: pKeyPh + pKeyCt). Wrapper
 * `AsINFilt6::call()` pass-through `$params` (không map từng key) nên phải
 * truyền đúng tên `pKeyCtM`/`pKeyCtD`.
 * SP chi tiết: `asINGetCT6M` / `asINGetCT6D` — 2 tham số `@pMa_cty, @pStt_rec`.
 *
 * ⚠️ Dữ liệu thật cty 001: `INPH6` = **0 dòng** (và `InCt6M`/`InCt6d` = 0) →
 * lưới rỗng là **đúng dữ liệu**, không phải lỗi.
 *
 * Pattern theo `Invchin3` (task 466) / `Invchin1` (task 103).
 */
class Invchin6 extends Component
{
    public const MA_CT = 'IN6';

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

            $rows = AsINFilt6::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCtM' => "ma_cty = '{$maCty}'",
                'pKeyCtD' => "ma_cty = '{$maCty}'",
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phiếu tháo dỡ lắp ráp: '.$e->getMessage();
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
                $chiTiet = collect(AsINGetCT6D::call([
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
        $items = $items->slice(0, 300)->values();

        return view('catalog::in.vch.invchin6', [
            'items' => $items,
            'total' => $total,
            'shown' => $items->count(),
            'chiTiet' => $chiTiet,
        ])->layout('catalog::layouts.app');
    }
}
