<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsSOGetDMTS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 211 — Danh mục thuế suất `SoDmTs` (menu 06.90.50).
 *
 * SP: asSOGetDMTS / asSOInsDMTS / asSOUpdDMTS / asSODelDMTS
 */
class Sodmts extends Component
{
    public string $search = '';

    public function render(): View
    {
        return view('catalog::so.dict.sodmts', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        $rows = AsSOGetDMTS::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_thue' => '',
            'pStruct' => '0',
        ]);

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_thue' => $item->ma_thue ?? $item->MA_THUE ?? '',
            'ten_thue' => $item->ten_thue ?? $item->TEN_THUE ?? '',
            'ts_gtgt' => $item->ts_gtgt ?? $item->TS_GTGT ?? 0,
            'tk_thue_co' => $item->tk_thue_co ?? $item->TK_THUE_CO ?? '',
            'kct' => (bool) ($item->kct ?? $item->KCT ?? false),
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            return $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_thue), $s) || str_contains(mb_strtolower((string) $it->ten_thue), $s))->values();
        }

        return $rows;
    }
}
