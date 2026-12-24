<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 480 — IN: Tính giá (3 menu, SP ghi — KHÔNG gọi):
 *   `14.10.26` → in.vch.incalgiatb      (asINCalGiaTB — tính giá trung bình tháng)
 *   `14.10.29` → in.vch.incalgiabqdd    (asINCalGiabqdd — tính giá bình quân di động)
 *   `14.10.32` → in.vch.incalgiantxt    (asInCalGiaFIFO — tính giá NTXT)
 *
 * Cả 3 SP đều **CÓ INSERT/UPDATE** (tính giá ghi vào bảng giá) → màn hình chỉ
 * hiển thị metadata `sysCalcInfo` (asGetCalcInfo) + tham số, KHÔNG gắn nút gọi.
 *
 * Bảng `sysCalcInfo`: menuid, spname, rettype, description, par0..par9.
 */
class Incalcgias extends Component
{
    public const MENU_ID = '14.10.26';

    public ?string $calcInfo = null;

    public ?string $spName = null;

    public ?string $description = null;

    public ?string $errorMessage = null;

    public function render(): View
    {
        $rows = [];
        try {
            $rows = DB::connection('sqlsrv')->select(
                'EXEC asGetCalcInfo @pMenuID=?',
                [static::MENU_ID]
            );
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được thông tin tính giá: '.$e->getMessage();
        }

        $meta = isset($rows[0]) ? (array) $rows[0] : [];

        $items = [
            [
                'menuid' => $meta['menuid'] ?? static::MENU_ID,
                'spname' => $meta['spname'] ?? '(không có)',
                'rettype' => $meta['rettype'] ?? '',
                'description' => $meta['description'] ?? '',
            ],
        ];

        return view('catalog::in.vch.incalcgias', [
            'items' => $items,
            'menuid' => static::MENU_ID,
            'total' => count($items),
        ])->layout('catalog::layouts.app');
    }
}
