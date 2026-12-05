<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2025-08-02 22:13:45
 */

namespace Diepxuan\Catalog\Http\Livewire\In\Dict;

use Diepxuan\Catalog\Queries\In\Dict\IndmkhoQuery;
use Diepxuan\Support\Collection;
use Illuminate\View\View;
use Livewire\Component;

class Indmkho extends Component
{
    public $pMa_kho;
    public $pStruct;
    protected $inDmKhos;

    public function mount(IndmkhoQuery $query): void
    {
        // Dùng CHUNG Query với API `/api/v1/in/dict/indmkho` — nghiệp vụ
        // "lấy danh sách kho" chỉ tồn tại một chỗ (IndmkhoQuery).
        // Không truyền ma_cty -> Query đọc công ty từ session qua CatalogService.
        $collection = $query->list(null, $this->pMa_kho ?? null);

        $this->inDmKhos = $collection instanceof Collection
            ? $collection
            : Collection::make($collection->all());
    }

    public function updated($property): void
    {
        // \Debugbar::info($property);
    }

    /**
     * Render the component.
     *
     * @return View
     */
    public function render()
    {
        // diepxuan/laravel-catalog/resources/views/in/dmkho.blade.php
        return view('catalog::in.dict.indmkho', [
            'inDmKhos' => $this->inDmKhos,
        ]);
    }
}
