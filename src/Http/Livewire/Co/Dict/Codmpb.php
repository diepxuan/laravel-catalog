<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Dict;

use Diepxuan\Simba\StoredProcedures\AsCOGetDMPB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 462 — CO: Bút toán phân bổ tự động (CODMPB), menu 18.90.20.
 *
 * Route: `co.dict.codmpb`.
 *
 * SP `asCOGetDMPB` (pMa_cty, pModuleId) → **2 dòng** (cty 002, module CO).
 * Cột: ma_cty, id, stt, ten_bt, tk_pb, so_ct, ksd, theospct, TheoBP, TheoTKDU,
 *      tien_pb, tien_pb_nt, cuser, luser, ...
 */
class Codmpb extends Component
{
    public string $search = '';

    public string $pModuleId = 'CO';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsCOGetDMPB::call([
                'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pModuleId' => $this->pModuleId,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được bút toán phân bổ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'id' => $item->id ?? '',
            'stt' => $item->stt ?? '',
            'ten_bt' => $item->ten_bt ?? '',
            'tk_pb' => $item->tk_pb ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'theospct' => (bool) ($item->theospct ?? false),
            'TheoBP' => (bool) ($item->TheoBP ?? false),
            'TheoTKDU' => (bool) ($item->TheoTKDU ?? false),
            'tien_pb' => $item->tien_pb ?? 0,
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ten_bt), $s)
                || str_contains(mb_strtolower((string) $it->tk_pb), $s)
                || str_contains(mb_strtolower((string) $it->so_ct), $s))->values();
        }

        return view('catalog::co.dict.codmpb', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
