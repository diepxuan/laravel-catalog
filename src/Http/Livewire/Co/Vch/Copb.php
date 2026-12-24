<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Vch;

use Diepxuan\Simba\StoredProcedures\AsCOGetDMPB12;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 468 — CO: Phân bổ chi phí tự động (COPB), menu 18.10.05.
 *
 * Route: `co.vch.copb`.
 *
 * SP đọc: `asCOGetDMPB12` (pMa_cty, pNam, pModuleId) → **2 dòng** (cty 002, module CO).
 * SP ghi (KHÔNG gọi): `asCOCalcPb` (CÓ INSERT/UPDATE — thao tác phân bổ).
 *
 * Menu cũng có `par2=asCOGetDMPB`, `par3=asCOGetDMPB12` (sysMenu 18.10.05).
 */
class Copb extends Component
{
    public string $pModuleId = 'CO';

    public string $pNam = '';

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->pNam = (string) now()->year;
    }

    public function render(): View
    {
        try {
            $rows = AsCOGetDMPB12::call([
                'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pNam' => (int) ($this->pNam ?: now()->year),
                'pModuleId' => $this->pModuleId,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phân bổ chi phí: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'id' => $item->id ?? '',
            'tk_nhan_pb' => $item->tk_nhan_pb ?? '',
            'ten_tk' => $item->ten_tk ?? '',
            'ma_spct' => $item->ma_spct ?? '',
            'ten_spct' => $item->ten_spct ?? '',
            'ma_bp' => $item->ma_bp ?? '',
            'ten_bp' => $item->ten_bp ?? '',
            'he_so' => $item->he_so ?? 0,
            'tien_nhan' => $item->tien_nhan ?? 0,
            'thang' => $item->thang ?? '',
            'nam' => $item->nam ?? '',
        ]);

        return view('catalog::co.vch.copb', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
