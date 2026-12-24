<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Dict;

use Diepxuan\Simba\StoredProcedures\AsFAGetDMBPSD;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 129 — FA: Danh mục bộ phận sử dụng `FaDmBpsd` (menu 20.90.08).
 *
 * SP: asFAGetDMBPSD (pMa_cty, pMa_bpsd, pStruct) → 3 dòng (cty 002).
 */
class Fadmbpsd extends Component
{
    public string $search = '';

    public function render(): View
    {
        $rows = AsFAGetDMBPSD::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_bpsd' => '',
            'pStruct' => '0',
        ]);

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_bpsd' => $item->ma_bpsd ?? $item->MA_BPSD ?? '',
            'ten_bpsd' => $item->ten_bpsd ?? $item->TEN_BPSD ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_bpsd), $s) || str_contains(mb_strtolower((string) $it->ten_bpsd), $s))->values();
        }

        return view('catalog::fa.dict.fadmbpsd', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
