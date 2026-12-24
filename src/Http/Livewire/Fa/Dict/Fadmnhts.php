<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Dict;

use Diepxuan\Simba\StoredProcedures\AsFAGetDMNHTS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 132 — FA: Danh mục nhóm tài sản `FaDmNhts` (menu 20.90.11).
 *
 * SP: asFAGetDMNHTS (pMa_cty, pMa_nhts, pStruct, pLoai_nh)
 * → 7 dòng (cty 002) / 0 dòng (cty 001).
 */
class Fadmnhts extends Component
{
    public string $search = '';

    public string $pLoai_nh = '';

    public function render(): View
    {
        $rows = AsFAGetDMNHTS::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_nhts' => '',
            'pStruct' => '0',
            'pLoai_nh' => $this->pLoai_nh,
        ]);

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_nhts' => $item->ma_nhts ?? $item->MA_NHTS ?? '',
            'loai_nh' => $item->loai_nh ?? $item->LOAI_NH ?? '',
            'ten_nhts' => $item->ten_nhts ?? $item->TEN_NHTS ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nhts), $s)
                || str_contains(mb_strtolower((string) $it->ten_nhts), $s))->values();
        }

        return view('catalog::fa.dict.fadmnhts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
