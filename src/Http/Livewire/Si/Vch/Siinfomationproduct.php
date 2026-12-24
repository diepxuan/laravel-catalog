<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 220 — SI: Thông tin sản phẩm & bản quyền (SiInfomationProduct).
 *
 * Route: `si.vch.siinfomationproduct`.
 * Dữ liệu: bảng `SiDmProduct` (3 dòng — ProductID, ProductName, Description).
 *
 * Form gốc chỉ hiển thị thông tin: tên sản phẩm, phiên bản, công ty,
 * thông tin database, website/email. Portal hiển thị từ DB + config app.
 */
class Siinfomationproduct extends Component
{
    public function render(): View
    {
        try {
            $products = DB::connection('sqlsrv')->table('SiDmProduct')
                ->orderBy('ProductID')->get();
        } catch (\Throwable $e) {
            report($e);
            $products = collect();
        }

        return view('catalog::si.vch.siinfomationproduct', [
            'products' => $products,
            'appName' => config('app.name'),
            'laravel' => app()->version(),
            'php' => PHP_VERSION,
            'company' => \CatalogService::company()?->name ?? '',
        ])->layout('catalog::layouts.app');
    }
}
