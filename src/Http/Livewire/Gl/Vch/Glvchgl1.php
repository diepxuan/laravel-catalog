<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Vch;

use Diepxuan\Simba\StoredProcedures\AsGLFilt1;
use Diepxuan\Simba\StoredProcedures\AsGLGetCt1;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 467 — GL: Phiếu kế toán (GLVchGL1), menu 02.10.02.
 *
 * Route: `gl.vch.glvchgl1`.
 *
 * SP danh sách: `asGLFilt1` (pKeyPh, pKeyCt — đoạn SQL WHERE) → **29 dòng**.
 * SP chi tiết:  `asGLGetCt1` (pMa_cty, pStt_rec, pStruct) → 2 dòng.
 *
 * Bảng: `GlPh1` (29 dòng cty 001), `GlCt1` (58 dòng).
 */
class Glvchgl1 extends Component
{
    public const MA_CT = 'GL1';

    public string $pSearch = '';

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
                $keyPh[] = "so_ct like N'%{$s}%'";
            }

            $rows = AsGLFilt1::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => "ma_cty = '{$maCty}'",
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phiếu kế toán: '.$e->getMessage();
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
            't_tt' => $item->t_tt ?? 0,
        ]);

        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                $chiTiet = collect(AsGLGetCt1::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $sttRec,
                    'pStruct' => '0',
                ]))->map(static fn ($r) => (object) [
                    'stt_rec0' => $r->stt_rec0 ?? '',
                    'tk' => $r->tk ?? '',
                    'tk_cn' => $r->tk_cn ?? '',
                    'dien_giai' => $r->dien_giai ?? '',
                    'ps_no' => $r->ps_no ?? 0,
                    'ps_co' => $r->ps_co ?? 0,
                    'ma_nt' => $r->ma_nt ?? '',
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('catalog::gl.vch.glvchgl1', [
            'items' => $items,
            'total' => $items->count(),
            'chiTiet' => $chiTiet,
        ])->layout('catalog::layouts.app');
    }
}
