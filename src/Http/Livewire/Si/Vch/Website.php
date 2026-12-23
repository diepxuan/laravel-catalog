<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Diepxuan\Magento\Magento;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 365 — SI: Quản lý website (Magento), route `si.vch.website`.
 *
 * Chuyển từ `SystemWebsiteController::index()` (REST Controller) sang
 * Livewire component. Logic giữ nguyên: lấy websites + store views + store
 * configs từ Magento API.
 */
class Website extends Component
{
    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $storeConfigs = Magento::store_configs()->get();
            $storeViews = Magento::store_views()->get()->map(static function ($storeView) use ($storeConfigs) {
                try {
                    $storeView->storeConfig = $storeConfigs->firstOrFail(static fn ($storeConfig) => $storeConfig->code === $storeView->code);
                } catch (\Throwable $th) {
                    // Bo qua neu khong co config.
                }

                return $storeView;
            });
            $websites = Magento::store_websites()->get()->map(static function ($website) use ($storeViews) {
                $website->storeViews = $storeViews->filter(static fn ($storeView) => $storeView->website_id === $website->id);

                return $website;
            });
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $websites = collect();
            $this->errorMessage = 'Không tải được website: '.$e->getMessage();
        }

        return view('catalog::si.vch.website', [
            'websites' => $websites,
        ])->layout('catalog::layouts.app');
    }
}
