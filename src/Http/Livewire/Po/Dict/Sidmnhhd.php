<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Dict;

use Diepxuan\Catalog\Http\Livewire\So\Dict\Sidmnhhd as BaseSidmnhhd;
use Illuminate\View\View;

/**
 * Task 084 — Nhóm hợp đồng (module Po), dùng chung bảng SiDmNhHd.
 */
class Sidmnhhd extends BaseSidmnhhd
{
    protected function moduleTitle(): string
    {
        return 'Nhóm hợp đồng - Mua hàng';
    }

    public function render(): View
    {
        $rows = \Diepxuan\Simba\StoredProcedures\AsSIGetDMNHHD::call([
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
}
