<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Vch;

use Diepxuan\Simba\StoredProcedures\AsARFilt4;
use Diepxuan\Simba\StoredProcedures\AsARGetPH4;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 508 — SO: Chung tu hach toan cong no phai thu / bu tru cong no
 * (ARVchAR4), menu 06.10.29 (type=1, active=1).
 *
 * Route: `so.vch.arvchar4`.
 *
 * SP danh sách: `asARFilt4` (**2 tham số** `@pKeyPh, @pKeyCt` — đoạn SQL WHERE)
 *   → cty 001: **0 dòng** (`ArPh4` = 0 dòng)
 * SP chi tiết: `asARGetPH4` (**4 tham số** `@pMa_cty, @pStt_rec, @pMa_ct, @pStruct`)
 *   (top 1 theo stt_rec; `pStruct='0'`)
 *
 * Bảng: `ArPh4` (21 cột), `ArCt4` (19 cột) — **0 dòng** cty 001.
 *
 * Pattern `Sovchso4` (task 465) + `Povchpo5` (task 464).
 */
class Arvchar4 extends Component
{
    public const MA_CT = 'AR4';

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
                $keyPh[] = "(so_ct like N'%{$s}%' or ma_kh like N'%{$s}%')";
            }
            if ('' !== $this->pMa_kh) {
                $s = str_replace('\'', '\'\'', $this->pMa_kh);
                $keyPh[] = "ma_kh like N'{$s}%'";
            }

            $rows = AsARFilt4::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => "ma_cty = '{$maCty}'",
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phiếu bù trừ công nợ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => isset($item->ngay_ct) ? substr((string) $item->ngay_ct, 0, 10) : '',
            'ma_nt' => $item->ma_nt ?? '',
            't_tien' => $item->t_tien ?? 0,
            't_thue_vao' => $item->t_thue_vao ?? 0,
            't_thue_ra' => $item->t_thue_ra ?? 0,
        ]);

        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                $chiTiet = collect(AsARGetPH4::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $sttRec,
                    'pMa_ct' => self::MA_CT,
                    'pStruct' => '0',
                ]))->map(static fn ($r) => (object) [
                    'stt_rec0' => $r->stt_rec0 ?? '',
                    'tk' => $r->tk ?? '',
                    'ma_kh' => $r->ma_kh ?? '',
                    'dien_giai' => $r->dien_giai ?? '',
                    'ps_no' => $r->ps_no ?? 0,
                    'ps_co' => $r->ps_co ?? 0,
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('catalog::so.vch.arvchar4', [
            'items' => $items,
            'total' => $items->count(),
            'chiTiet' => $chiTiet,
        ])->layout('catalog::layouts.app');
    }
}
