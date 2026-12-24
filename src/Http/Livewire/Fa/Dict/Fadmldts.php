<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Dict;

use Diepxuan\Simba\StoredProcedures\AsFaGetDMLDTG;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 242 — FA: Lý do tăng giảm tài sản (FaDmLdtg), menu 20.90.05.
 *
 * Route: `fa.dict.fadmldts`.
 *
 * SP `asFaGetDMLDTG` (pMa_cty, pMa_ldtg, pStruct) → **7 dòng (cty 002)**
 * — cty 001 = 0 dòng.
 *
 * Cột: ma_cty, ma_ldtg, tg, ten_ldtg, ksd, cdate, cuser, ldate, luser
 */
class Fadmldts extends Component
{
    public string $search = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsFaGetDMLDTG::call([
                'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pMa_ldtg' => '',
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được lý do tăng giảm: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ldtg' => $item->ma_ldtg ?? '',
            'tg' => $item->tg ?? '',
            'ten_ldtg' => $item->ten_ldtg ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ldtg), $s)
                || str_contains(mb_strtolower((string) $it->ten_ldtg), $s))->values();
        }

        return view('catalog::fa.dict.fadmldts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
