<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Dict;

use Diepxuan\Simba\StoredProcedures\AsGLGetDMKC;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 470 — GL: Danh mục bút toán kết chuyển tự động (GLDMKC), menu 18.90.17.
 *
 * Route: `gl.dict.gldmkc`? -> thực tế theo metadata: `co.dict.gldmkc` (menuid 18.90.17).
 *
 * SP `asGLGetDMKC` (pMa_cty, pModuleid, pStruct) →
 *   module GL: cty 001 = **13 dòng**, cty 002 = 15 dòng
 *   module CO: cty 002 = 1 dòng, cty 001 = 0 dòng
 *
 * Cột: ma_cty, moduleid, tk, tk_du, id, stt, tag, ten_bt, kc_bp, kc_hd,
 *      kc_spct, kc_phi, kc_lo, loai_kc, ten_loai, kc_dt_ps, so_ct, stt_seq,
 *      ksd, cdate, ldate, cuser, luser
 */
class Gldmkc extends Component
{
    public string $pModuleid = 'GL';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsGLGetDMKC::call([
                'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pModuleid' => $this->pModuleid,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục bút toán kết chuyển: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'id' => $item->id ?? '',
            'moduleid' => $item->moduleid ?? '',
            'ten_bt' => $item->ten_bt ?? '',
            'tk' => $item->tk ?? '',
            'tk_du' => $item->tk_du ?? '',
            'loai_kc' => $item->loai_kc ?? '',
            'ten_loai' => $item->ten_loai ?? '',
            'so_ct' => $item->so_ct ?? '',
            'stt' => $item->stt ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
        ]);

        return view('catalog::gl.dict.gldmkc', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
