<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 481 — FA/CO: Tính toán & phân bổ (8 menu từ `sysCalcInfo`).
 *
 * Các SP đều **CÓ INSERT/UPDATE** → màn hình chỉ hiển thị metadata
 * `sysCalcInfo` (asGetCalcInfo), KHÔNG gắn nút gọi.
 *
 * | menuid | SP | Mô tả |
 * |---|---|---|
 * | 20.10.23 | asFaCalDepreciation | Tính khấu hao TSCĐ |
 * | 20.10.29 | asFaDelDepreciation | Xoá khấu hao TSCĐ |
 * | 20.10.35 | asFAPost2GlCt | Phân bổ khấu hao TSCĐ |
 * | 20.10.38 | asFADelPostGlCt | Xoá phân bổ khấu hao TSCĐ |
 * | 20.15.08 | asFaCcCalDepreciation | Phân bổ công cụ dụng cụ |
 * | 20.15.11 | asFADelPostCc2GlCt | Xoá phân bổ CCDC |
 * | 17.15.05 | asCoCpCalDepreciation | Phân bổ chi phí trả trước |
 * | 17.15.11 | asCODelPostCp2GlCt | Xoá phân bổ chi phí trả trước |
 */
class Facalcgia extends Component
{
    public const MENU_ID = '20.10.23';

    public ?string $errorMessage = null;

    public function render(): View
    {
        $rows = [];
        try {
            $rows = DB::connection('sqlsrv')->select('EXEC asGetCalcInfo @pMenuID=?', [static::MENU_ID]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được thông tin tính toán: '.$e->getMessage();
        }

        $meta = isset($rows[0]) ? (array) $rows[0] : [];
        $items = [[
            'menuid' => $meta['menuid'] ?? static::MENU_ID,
            'spname' => $meta['spname'] ?? '(không có)',
            'description' => $meta['description'] ?? '',
        ]];

        return view('catalog::fa.vch.facalcgia', [
            'items' => $items,
            'menuid' => static::MENU_ID,
        ])->layout('catalog::layouts.app');
    }
}
