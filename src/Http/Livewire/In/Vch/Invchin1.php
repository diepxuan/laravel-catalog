<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Vch;

use Diepxuan\Simba\StoredProcedures\AsINFilt1;
use Diepxuan\Simba\StoredProcedures\AsINGetCT1;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 103 — IN: Phiếu nhập kho (INVchIN1), menu 14.10.02.
 *
 * Route: `in.vch.invchin1` (tự sinh từ `In/Vch/Invchin1.php` — menu active,
 * `type = 1`).
 *
 * SP danh sách: `asINFilt1` (`pKeyPh`, `pKeyCt` — đoạn SQL WHERE) — đọc
 * **`INPH1`** (bảng **0 dòng** trong DB → lưới rỗng).
 * SP chi tiết:  `asINGetCT1` (`pMa_cty`, `pStt_rec`, `pStruct`) — đọc `INCT1`
 * (bảng **0 dòng**).
 *
 * ⚠️ Dữ liệu thật cty 001: `INPH1` = **0 dòng**, `INPH2` = 0, `INPH5` = 0,
 * `INPH6` = 0 — chỉ **INPH3 = 22.936** (INVchIN3 — task 466). Nên màn hình
 * này rỗng là **đúng dữ liệu**, không phải lỗi.
 *
 * Pattern theo `Invchin3` (task 466): master-detail, search + lọc mã KH.
 */
class Invchin1 extends Component
{
    public const MA_CT = 'IN1';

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
                // asINFilt1/INPH1 KHONG co cot `so_hd` (khac asINFilt3) — chi
                // tim theo so_ct / ma_kh / dien_giai.
                $keyPh[] = "(so_ct like N'%{$s}%' or ma_kh like N'%{$s}%' or dien_giai like N'%{$s}%')";
            }
            if ('' !== $this->pMa_kh) {
                $s = str_replace('\'', '\'\'', $this->pMa_kh);
                $keyPh[] = "ma_kh like N'{$s}%'";
            }

            $rows = AsINFilt1::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => "ma_cty = '{$maCty}'",
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phiếu nhập kho: '.$e->getMessage();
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
                $chiTiet = collect(AsINGetCT1::call([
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
                ])->slice(0, 300)->values();
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $total = $items->count();
        // Gioi han 300 dong dau cho UI (dong nhat Invchin3).
        $items = $items->slice(0, 300)->values();

        return view('catalog::in.vch.invchin1', [
            'items' => $items,
            'total' => $total,
            'shown' => $items->count(),
            'chiTiet' => $chiTiet,
        ])->layout('catalog::layouts.app');
    }
}
