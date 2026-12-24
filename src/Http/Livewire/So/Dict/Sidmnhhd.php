<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Catalog\Http\Livewire\So\Dict\Concerns\HasSimpleDictionary;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMNHHD;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 084 — SI: Danh mục nhóm hợp đồng `SiDmNhHd` (menu 06.90.31).
 *
 * SP đọc: `asSIGetDMNHHD` (pMa_cty, pMa_nhhd, pStruct) → 4 dòng (cty 002).
 * Dùng chung bảng `SiDmNhHd` cho SO (06.90.31), PO (10.90.07), IN (14.90.25).
 */
class Sidmnhhd extends Component
{
    public string $search = '';

    public function render(): View
    {
        $rows = AsSIGetDMNHHD::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_nhhd' => '',
            'pStruct' => '0',
        ]);

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_nhhd' => $item->ma_nhhd ?? $item->MA_NHHD ?? '',
            'ten_nhhd' => $item->ten_nhhd ?? $item->TEN_NHHD ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nhhd), $s)
                || str_contains(mb_strtolower((string) $it->ten_nhhd), $s))->values();
        }

        return view('catalog::so.dict.sidmnhhd', [
            'items' => $items,
            'total' => $items->count(),
            'moduleTitle' => $this->moduleTitle(),
        ])->layout('catalog::layouts.app');
    }

    protected function moduleTitle(): string
    {
        return 'Nhóm hợp đồng - Bán hàng';
    }
}
