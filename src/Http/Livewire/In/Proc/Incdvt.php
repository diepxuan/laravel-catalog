<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Proc;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 115 — IN: Nhập số tồn đầu kỳ (InCdVt), menu 14.10.32 (type=6).
 *
 * Route: `in.proc.incdvt`.
 * SP `asINGetCDVT` (pMa_cty, pNam, pMa_vt, pMa_kho, pMa_vitri, pTk_vt)
 * → 15.015 dòng (cty 001, năm 2026).
 */
class Incdvt extends Component
{
    public ?string $pNam = null;

    public string $pMa_vt = '';

    public string $pMa_kho = '';

    public string $pTk_vt = '';

    public string $search = '';

    public ?string $errorMessage = null;

    public int $total = 0;

    public function mount(): void
    {
        $this->pNam = (string) now()->year;
    }

    public function render(): View
    {
        try {
            $rows = DB::connection('sqlsrv')->select(
                "EXEC asINGetCDVT @pMa_cty=?, @pNam=?, @pMa_vt=?, @pMa_kho=?, @pMa_vitri=?, @pTk_vt=?",
                [
                    (string) \CatalogService::company()->id,
                    (int) ($this->pNam ?? now()->year),
                    $this->pMa_vt,
                    $this->pMa_kho,
                    '',
                    $this->pTk_vt,
                ]
            );
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = [];
            $this->errorMessage = 'Không tải được số tồn đầu kỳ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'nam' => $item->nam ?? '',
            'ma_vt' => $item->ma_vt ?? '',
            'ten_vt' => $item->ten_vt ?? '',
            'ma_kho' => $item->ma_kho ?? '',
            'ma_lo' => $item->ma_lo ?? '',
            'tk_vt' => $item->tk_vt ?? '',
            'ma_nt' => $item->ma_nt ?? '',
            'so_luong' => $item->so_luong ?? 0,
            'tien_nt' => $item->tien_nt ?? 0,
            'tien' => $item->tien ?? 0,
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_vt), $s)
                || str_contains(mb_strtolower((string) $it->ten_vt), $s))->values();
        }

        $this->total = $items->count();

        return view('catalog::in.proc.incdvt', [
            'items' => $items->slice(0, 500)->values(),
            'total' => $this->total,
        ])->layout('catalog::layouts.app');
    }
}
