<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMTGNT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 479 — CA: Tỷ giá ngoại tệ (SiDmTgNt), menu 90.10.29.
 *
 * Route: `ca.dict.sidmtgnt`.
 * SP `asSIGetDMTGNT` (pMa_cty) → **29 dòng (cty 001)**.
 */
class Sidmtgnt extends Component
{
    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsSIGetDMTGNT::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được tỷ giá ngoại tệ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_nt' => $item->ma_nt ?? '',
            'ngay_tg' => isset($item->ngay_tg) ? substr((string) $item->ngay_tg, 0, 10) : '',
            'ty_gia' => $item->ty_gia ?? 0,
        ]);

        return view('catalog::ca.dict.sidmtgnt', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
