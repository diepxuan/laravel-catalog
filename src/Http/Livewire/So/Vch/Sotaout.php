<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 061 — SO: Xuất dữ liệu bán hàng / hoá đơn GTGT đầu ra (SOTaOut).
 *
 * Route: `so.vch.sotaout` (menu 06.10.35, type=1).
 * SP đọc: `asGetTAOUT` (pMa_cty, pStt_rec, pStt_rec0, pStruct) → 84.932 dòng.
 *
 * Dữ liệu lớn → giới hạn 500 dòng đầu (kèm tổng số để Sếp biết).
 */
class Sotaout extends Component
{
    public string $search = '';

    public string $pStt_rec = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = DB::connection('sqlsrv')->select(
                "EXEC asGetTAOUT @pMa_cty=?, @pStt_rec=?, @pStt_rec0=?, @pStruct='0'",
                [(string) \CatalogService::company()->id, $this->pStt_rec, '']
            );
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = [];
            $this->errorMessage = 'Không tải được hoá đơn đầu ra: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'ngay_ct' => isset($item->ngay_ct) ? substr((string) $item->ngay_ct, 0, 10) : '',
            'so_ct' => $item->so_ct ?? '',
            'so_seri' => $item->so_seri ?? '',
            'ma_kh' => $item->ma_kh ?? '',
            'ten_kh' => $item->ten_kh ?? '',
            't_tien' => $item->t_tien ?? 0,
            't_thue' => $item->t_thue ?? 0,
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->so_ct), $s)
                || str_contains(mb_strtolower((string) $it->ma_kh), $s)
                || str_contains(mb_strtolower((string) $it->ten_kh), $s))->values();
        }

        $total = $items->count();
        $items = $items->slice(0, 500)->values();

        return view('catalog::so.vch.sotaout', [
            'items' => $items,
            'total' => $total,
            'shown' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
