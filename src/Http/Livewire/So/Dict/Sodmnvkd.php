<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsSOGetDMNVKD;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 210 — Danh mục nhân viên kinh doanh `SoDmNvkd` (menu 06.90.38).
 *
 * SP: asSOGetDMNVKD / asSOInsDMNVKD / asSOUpdDMNVKD / asSODelDMNVKD
 * 11 dòng (cty 001).
 */
class Sodmnvkd extends Component
{
    public string $search = '';

    public function render(): View
    {
        return view('catalog::so.dict.sodmnvkd', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        $rows = AsSOGetDMNVKD::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_nvkd' => '',
            'pStruct' => '0',
        ]);

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_nvkd' => $item->ma_nvkd ?? $item->MA_NVKD ?? '',
            'ten_nvkd' => $item->ten_nvkd ?? $item->TEN_NVKD ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            return $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nvkd), $s) || str_contains(mb_strtolower((string) $it->ten_nvkd), $s))->values();
        }

        return $rows;
    }
}
