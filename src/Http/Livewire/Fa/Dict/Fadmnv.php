<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Fa\Dict;

use Diepxuan\Simba\StoredProcedures\AsFAGetDMNV;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 243 — Danh mục nguồn vốn `FaDmNv` (menu 20.90.02).
 *
 * SP: asFAGetDMNV (pMa_cty, pMa_nv, pStruct) / asFAInsDMNV / asFAUpdDMNV /
 *     asFADelDMNV
 */
class Fadmnv extends Component
{
    public string $search = '';

    public function render(): View
    {
        return view('catalog::fa.dict.fadmnv', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        $rows = AsFAGetDMNV::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_nv' => '',
            'pStruct' => '0',
        ]);

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_nv' => $item->ma_nv ?? $item->MA_NV ?? '',
            'ten_nv' => $item->ten_nv ?? $item->TEN_NV ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            return $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nv), $s) || str_contains(mb_strtolower((string) $it->ten_nv), $s))->values();
        }

        return $rows;
    }
}
