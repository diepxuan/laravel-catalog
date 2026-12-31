<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Dict;

use Diepxuan\Simba\StoredProcedures\AsCOGetDMSPCT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 469 — CO: Danh mục sản phẩm / công trình (CODMSPCT), menu 18.90.02 & 18.90.05.
 *
 * Route: `co.dict.codmspct189002` (menu 18.90.02 — Sản phẩm) và
 *        `co.dict.codmspct189005` (menu 18.90.05 — Công trình).
 *
 * SP `asCOGetDMSPCT` (pMa_cty, pMa_spct, pStruct, pIsSP) → **19 dòng (cty 001)**,
 * 5 dòng (cty 002) khi `pIsSP='1'` (sản phẩm).
 *
 * ⚠️ `a.san_pham = @pIsSP` (dấu `=` — KHÔNG phải LIKE). `pStruct` phải = '0'.
 *    Wrapper `AsCOGetDMSPCT` đã fix (trước truyền `[]` rỗng → luôn 0 dòng).
 *
 * Hai menu dùng chung bảng CODMSPCT nhưng khác `san_pham`:
 *   - 18.90.02 Sản phẩm:  san_pham = 1
 *   - 18.90.05 Công trình: san_pham = 0
 */
class Codmspct extends Component
{
    public const SAN_PHAM = '1';

    public string $pMa_spct = '';

    public string $pIsSP = self::SAN_PHAM;

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsCOGetDMSPCT::call([
                'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pMa_spct' => $this->pMa_spct,
                'pStruct' => '0',
                'pIsSP' => $this->pIsSP,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục sản phẩm/công trình: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_spct' => $item->ma_spct ?? '',
            'ten_spct' => $item->ten_spct ?? '',
            'dvt' => $item->dvt ?? '',
            'ma_nhspct' => $item->ma_nhspct ?? '',
            'ten_nhspct' => $item->ten_nhspct ?? '',
            'san_pham' => $item->san_pham ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::co.dict.codmspct', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
