<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMBP;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 430 — SIDMBP: Danh mục bộ phận (3 menu: SO 06.90.35, PO 10.90.11, GL 90.10.23).
 *
 * Route: `so.dict.sidmbp` (`po.dict.sidmbp`, `gl.dict.sidmbp`).
 *
 * SP `asSIGetDMBP` (pMa_cty, pMa_bp, pStruct) → **7 dòng (cty 001)**,
 * 4 dòng (cty 002).
 *
 * Cột: ma_cty, ma_bp, ten_bp, ksd, cdate, cuser, ldate, luser
 */
class Sidmbp extends Component
{
    public const MODULE_SLUG = 'so';

    public string $pMa_bp = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsSIGetDMBP::call([
                'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pMa_bp' => $this->pMa_bp,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục bộ phận: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_bp' => $item->ma_bp ?? '',
            'ten_bp' => $item->ten_bp ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
        ]);

        if ('' !== $this->pMa_bp) {
            $s = mb_strtolower($this->pMa_bp);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_bp), $s)
                || str_contains(mb_strtolower((string) $it->ten_bp), $s))->values();
        }

        return view('catalog::so.dict.sidmbp', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
