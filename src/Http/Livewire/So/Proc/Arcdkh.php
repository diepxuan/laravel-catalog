<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Proc;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 004 — AR: Số dư đầu kỳ công nợ khách hàng (ARCDKH).
 *
 * Route: `so.proc.arcdkh` (menu 06.10.40) — cùng DLL dùng chung cho
 * `po.proc.arcdkh` (10.10.44, công nợ phải trả).
 *
 * SP `asARGetCDKH` (pMa_Cty, pNam, pTk, pMa_kh, pMa_hd, pMa_bp, pMa_spct, pLoai)
 * → 351 dòng (cty 001, năm 2026).
 */
class Arcdkh extends Component
{
    public ?string $pNam = null;

    public string $pTk = '';

    public string $pMa_kh = '';

    public string $search = '';

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->pNam = (string) now()->year;
    }

    public function render(): View
    {
        try {
            $rows = DB::connection('sqlsrv')->select(
                "EXEC asARGetCDKH @pMa_Cty=?, @pNam=?, @pTk=?, @pMa_kh=?, @pMa_hd='', @pMa_bp='', @pMa_spct='', @pLoai=''",
                [
                    (string) \CatalogService::company()->id,
                    (int) ($this->pNam ?: now()->year),
                    $this->pTk,
                    $this->pMa_kh,
                ]
            );
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = [];
            $this->errorMessage = 'Không tải được công nợ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'tk' => $item->tk ?? '',
            'ten_tk' => $item->ten_tk ?? '',
            'ma_kh' => $item->ma_kh ?? '',
            'ten_kh' => $item->ten_kh ?? '',
            'ma_hd' => $item->ma_hd ?? '',
            'ten_hd' => $item->ten_hd ?? '',
            'du_no' => $item->du_no ?? 0,
            'du_co' => $item->du_co ?? 0,
            'ma_nt' => $item->ma_nt ?? '',
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_kh), $s)
                || str_contains(mb_strtolower((string) $it->ten_kh), $s)
                || str_contains(mb_strtolower((string) $it->tk), $s))->values();
        }

        return view('catalog::so.proc.arcdkh', [
            'items' => $items,
            'total' => $items->count(),
            'moduleTitle' => $this->moduleTitle(),
        ])->layout('catalog::layouts.app');
    }

    protected function moduleTitle(): string
    {
        return 'Số dư đầu kỳ công nợ phải thu';
    }
}
