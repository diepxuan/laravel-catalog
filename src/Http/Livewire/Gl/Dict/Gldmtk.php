<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2025-05-28 12:51:49
 */

namespace Diepxuan\Catalog\Http\Livewire\Gl\Dict;

use Diepxuan\Catalog\Models\Simba\GlDmTk as GlDmTkModel;
use Illuminate\View\View;
use Livewire\Component;

class Gldmtk extends Component
{
    public $glDmTks;

    public function mount(): void
    {
        // Bat buoc loc ma_cty tuong minh (global scope onlyFirstCompany da bo).
        $this->glDmTks = GlDmTkModel::query()
            ->where('ma_cty', \Diepxuan\Catalog\Support\CompanyCode::current())
            ->get()
        ;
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
        // diepxuan/laravel-catalog/resources/views/gl/taikhoan.blade.php
        return view('catalog::gl.dict.gldmtk')->layout('catalog::layouts.app');
    }
}
