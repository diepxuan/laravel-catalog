<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\In\Dict;

use Diepxuan\Simba\StoredProcedures\AsINGetDMLO;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 106 — Danh mục lô hàng `InDmLo` (menu 14.90.20).
 *
 * SP: asINGetDMLO / asINInsDMLO / asINUpdDMLO / asINDelDMLO
 */
class Indmlo extends Component
{
    public string $search = '';

    public function render(): View
    {
        return view('catalog::in.dict.indmlo', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        $rows = AsINGetDMLO::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_lo' => '',
            'pStruct' => '0',
        ]);

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_lo' => $item->ma_lo ?? $item->MA_LO ?? '',
            'ten_lo' => $item->ten_lo ?? $item->TEN_LO ?? '',
            'han_dung' => isset($item->han_dung) ? substr((string) $item->han_dung, 0, 10) : '',
            'trang_thai' => $item->trang_thai ?? $item->TRANG_THAI ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            return $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_lo), $s) || str_contains(mb_strtolower((string) $it->ten_lo), $s))->values();
        }

        return $rows;
    }
}
