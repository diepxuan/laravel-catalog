<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMNGH;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 479 — CA: Danh mục ngân hàng (SiDmNgh), menu 04.90.08.
 *
 * Route: `ca.dict.sidmngh`.
 * SP `asSIGetDMNGH` (pMa_cty, pMa_ngh, pStruct) → **47 dòng (cty 001 & 002)**.
 */
class Sidmngh extends Component
{
    public string $pMa_ngh = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsSIGetDMNGH::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pMa_ngh' => $this->pMa_ngh,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục ngân hàng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ngh' => $item->ma_ngh ?? '',
            'ten_ngh' => $item->ten_ngh ?? '',
            'ghi_chu' => $item->ghi_chu ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
        ]);

        return view('catalog::ca.dict.sidmngh', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
