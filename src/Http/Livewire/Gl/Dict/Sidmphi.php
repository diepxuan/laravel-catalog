<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMPHI;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 478 — GL: Danh mục khoản mục phí (SiDmPhi), 2 menu:
 *   `17.90.04` → gl.dict.sidmphi179004
 *   `90.10.20` → gl.dict.sidmphi901020
 *
 * SP `asSIGetDMPHI` (pMa_cty, pMa_phi, pStruct) → **7 dòng (cty 001)**
 * 4 dòng (cty 002).
 *
 * Cột: ma_cty, ma_phi, ten_phi, ksd, cdate, cuser, ldate, luser
 */
class Sidmphi extends Component
{
    public string $pMa_phi = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsSIGetDMPHI::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pMa_phi' => $this->pMa_phi,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục khoản mục phí: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_phi' => $item->ma_phi ?? '',
            'ten_phi' => $item->ten_phi ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
        ]);

        if ('' !== $this->pMa_phi) {
            $s = mb_strtolower($this->pMa_phi);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_phi), $s)
                || str_contains(mb_strtolower((string) $it->ten_phi), $s))->values();
        }

        return view('catalog::gl.dict.sidmphi', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
