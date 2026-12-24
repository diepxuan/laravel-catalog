<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Proc;

use Diepxuan\Simba\StoredProcedures\AsGLGetCdTk;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 471 — GL: Số dư đầu kỳ các tài khoản (GLCDTK), menu 02.10.14.
 *
 * Route: `gl.proc.glcdtk`. Khai báo THAM SỐ ĐẦU KỲ tài khoản (không phải bút toán).
 *
 * SP `asGLGetCdTk` (pMa_cty, pNam) → **98 dòng (cty 001, nam 2016/0)**,
 * 96 dòng (cty 002).
 *
 * Cột: tk, ma_nt, du_no00, du_co00, du_no_nt00, du_co_nt00, du_no, du_co,
 *      du_no_nt, du_co_nt, ten_tk, ...
 */
class Glcdtk extends Component
{
    public string $pNam = '';

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->pNam = (string) now()->year;
    }

    public function render(): View
    {
        try {
            $rows = AsGLGetCdTk::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pNam' => (int) $this->pNam,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được số dư đầu kỳ tài khoản: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'tk' => $item->tk ?? '',
            'ten_tk' => $item->ten_tk ?? '',
            'ma_nt' => $item->ma_nt ?? '',
            'du_no' => $item->du_no ?? 0,
            'du_co' => $item->du_co ?? 0,
            'du_no_nt' => $item->du_no_nt ?? 0,
            'du_co_nt' => $item->du_co_nt ?? 0,
        ]);

        return view('catalog::gl.proc.glcdtk', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
