<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMCT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 477 — SI: Khai báo các màn hình nhập chứng từ (SIDMCT), menu 90.10.02.
 *
 * Route: `si.vch.sidmct`.
 *
 * SP `asSIGetDMCT` (pMa_cty, pMa_ct, pPhan_he, pLanguage, pStruct) →
 *   cty 001 = **31 dòng**, cty 002 = 31 dòng (bảng SiDmCt có 51 dòng).
 *
 * Cột: ma_cty, ma_ct, phan_he, ma_ct_me, ten_ct, tk_no, tk_co, ma_nt, so_lien,
 *      stt_nkc, stt_ntxt, ct_dc, loc_nsd, vv, spct, phi, bp, lo, sp_post,
 *      sp_process, ph, ct, sd, nxt, menuid, vn_prefix, vn_sequence, ...
 */
class Sidmct extends Component
{
    public string $pPhan_he = '';

    public string $pMa_ct = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsSIGetDMCT::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pMa_ct' => $this->pMa_ct,
                'pPhan_he' => $this->pPhan_he,
                'pLanguage' => 'vi-VN',
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được khai báo màn hình chứng từ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ct' => $item->ma_ct ?? '',
            'phan_he' => $item->phan_he ?? '',
            'ten_ct' => $item->ten_ct ?? '',
            'ma_ct_me' => $item->ma_ct_me ?? '',
            'tk_no' => $item->tk_no ?? '',
            'tk_co' => $item->tk_co ?? '',
            'ma_nt' => $item->ma_nt ?? '',
            'so_lien' => $item->so_lien ?? '',
            'menuid' => $item->menuid ?? '',
            'vn_prefix' => $item->vn_prefix ?? '',
        ]);

        if ('' !== $this->pPhan_he) {
            $s = mb_strtolower($this->pPhan_he);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->phan_he), $s))->values();
        }
        if ('' !== $this->pMa_ct) {
            $s = mb_strtolower($this->pMa_ct);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ct), $s)
                || str_contains(mb_strtolower((string) $it->ten_ct), $s))->values();
        }

        return view('catalog::si.vch.sidmct', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
