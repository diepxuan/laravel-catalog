<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMNT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 479 — CA: Danh mục ngoại tệ (SiDmNt), menu 90.10.26.
 *
 * Route: `ca.dict.sidmnt`.
 * SP `asSIGetDMNT` (pMa_cty, pMa_nt, pStruct) → **7 dòng (cty 001)**, 5 (cty 002).
 */
class Sidmnt extends Component
{
    public string $pMa_nt = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsSIGetDMNT::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pMa_nt' => $this->pMa_nt,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục ngoại tệ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_nt' => $item->ma_nt ?? '',
            'ten_nt' => $item->ten_nt ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
        ]);

        return view('catalog::ca.dict.sidmnt', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
