<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Diepxuan\Simba\StoredProcedures\AsAPFilt4;
use Diepxuan\Simba\StoredProcedures\AsApGetPH4;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 509 — PO: Phieu bu tru cong no phai tra (APVchAP4), menu 10.10.38
 * (type=1, active=1).
 *
 * Route: `po.vch.apvchap4`.
 *
 * SP danh sach: `asAPFilt4` (**2 tham so** `@pKeyPh, @pKeyCt` — doan SQL WHERE)
 *   -> cty 001: **0 dong** (`ApPh4` = 0 dong)
 * SP chi tiet: `asApGetPH4` (**4 tham so** `@pMa_cty, @pStt_rec, @pMa_ct, @pStruct`)
 *
 * Bang: `ApPh4`, `ApCt4` — 0 dong cty 001. `ApTt` = 4377.
 */
class Apvchap4 extends Component
{
    public const MA_CT = 'AP4';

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

            $rows = AsAPFilt4::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => "ma_cty = '{$maCty}'",
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phiếu bù trừ công nợ phải trả: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => isset($item->ngay_ct) ? substr((string) $item->ngay_ct, 0, 10) : '',
            'ma_nt' => $item->ma_nt ?? '',
            't_tien' => $item->t_tien ?? 0,
            'trang_thai' => $item->trang_thai ?? '',
        ]);

        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                $chiTiet = collect(AsApGetPH4::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $sttRec,
                    'pMa_ct' => self::MA_CT,
                    'pStruct' => '0',
                ]))->map(static fn ($r) => (object) [
                    'stt_rec' => $r->stt_rec ?? '',
                    'stt_rec0' => $r->stt_rec0 ?? '',
                    'tk' => $r->tk ?? '',
                    'tk_cn' => $r->tk_cn ?? '',
                    'ma_kh' => $r->ma_kh ?? '',
                    'dien_giai' => $r->dien_giai ?? '',
                    'ps_no' => $r->ps_no ?? 0,
                    'ps_co' => $r->ps_co ?? 0,
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('catalog::po.vch.apvchap4', [
            'items' => $items,
            'total' => $items->count(),
            'chiTiet' => $chiTiet,
        ])->layout('catalog::layouts.app');
    }
}
