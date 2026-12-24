<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFaGetDMTS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 473 — FA: Sổ tài sản cố định (FADMTS), menu 20.10.02.
 *
 * Route: `fa.vch.fadmts`.
 *
 * SP `asFaGetDMTS` (pMa_cty, pMa_ts, pStruct) →
 *   cty 001 = **0 dòng** (không có TSCĐ)
 *   cty 002 = **1 dòng** (TS001 — mặt bằng showroom)
 *
 * Bảng `FaDmTs` — 1 dòng cty 002 (60 cột).
 */
class Fadmts extends Component
{
    public string $pMa_ts = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        $maCty = (string) \CatalogService::company()->id;

        try {
            $rows = AsFaGetDMTS::call([
                'pMa_cty' => $maCty,
                'pMa_ts' => $this->pMa_ts,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được sổ tài sản cố định: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ts' => $item->ma_ts ?? '',
            'ten_ts' => $item->ten_ts ?? '',
            'dvt' => $item->dvt ?? '',
            'so_luong' => $item->so_luong ?? 0,
            'nha_cc' => $item->nha_cc ?? '',
            'nuoc_sx' => $item->nuoc_sx ?? '',
            'nam_sx' => $item->nam_sx ?? '',
            'ngay_dvsd' => isset($item->ngay_dvsd) ? substr((string) $item->ngay_dvsd, 0, 10) : '',
            'ma_bpsd' => $item->ma_bpsd ?? '',
            'ma_spct' => $item->ma_spct ?? '',
            'tk_ts' => $item->tk_ts ?? '',
        ]);

        return view('catalog::fa.vch.fadmts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
