<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Vch;

use Diepxuan\Simba\StoredProcedures\AsGLGetDMKC4KC;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 483 — GL/CO: Kết chuyển tự động (GLPost2GLKC), 2 menu:
 *   `02.10.05` → gl.vch.glpost2glkc  (par1='GL')
 *   `18.10.02` → co.vch.glpost2glkc  (par1='CO')
 *
 * SP đọc: `asGLGetDMKC4KC` (pMa_cty, pModuleid, pStruct) → 13 dòng (GL, cty 001)
 * SP GHI (KHÔNG gọi): `asGLCrtKC` (tạo kết chuyển) + `asGLDelKC` (xoá kết chuyển)
 *
 * `sysMenu.par1` = moduleid (GL / CO) — DLL `GLPost2GLKC.dll` đọc
 * `MyMenuInfo.par1` để chọn module.
 */
class Glpost2glkc extends Component
{
    public const MODULE_ID = 'GL';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsGLGetDMKC4KC::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pModuleid' => static::MODULE_ID,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục kết chuyển: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'id' => $item->id ?? '',
            'stt' => $item->stt ?? '',
            'ten_bt' => $item->ten_bt ?? '',
            'tk' => $item->tk ?? '',
            'tk_du' => $item->tk_du ?? '',
            'loai_kc' => $item->loai_kc ?? '',
            'ten_loai' => $item->ten_loai ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
        ]);

        return view('catalog::gl.vch.glpost2glkc', [
            'items' => $items,
            'total' => $items->count(),
            'moduleId' => static::MODULE_ID,
        ])->layout('catalog::layouts.app');
    }
}
