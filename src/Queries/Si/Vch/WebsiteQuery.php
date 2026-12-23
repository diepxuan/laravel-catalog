<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Si\Vch;

use Diepxuan\Magento\Magento;
use Illuminate\Support\Collection;

/**
 * Đọc danh sách website từ **Magento** — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Si\Vch\Website` và API
 * `Api\V1\Si\Vch\WebsiteController` đều gọi class này.
 *
 * ## Nguồn dữ liệu KHÁC với các danh mục khác
 *
 * Các danh mục SimbaERP dùng SP SQL Server; riêng màn này lấy từ **Magento
 * REST API** (package `diepxuan/laravel-magento`). Ba nhóm dữ liệu:
 *
 * | Method | Nội dung |
 * |---|---|
 * | `Magento::store_websites()` | website (id, name, code, ...) |
 * | `Magento::store_views()` | store view (code, website_id, ...) |
 * | `Magento::store_configs()` | config từng store view |
 *
 * Web gộp: website → storeViews (lọc `website_id`) → storeConfig (theo `code`).
 *
 * ## VÌ SAO CHỈ ĐỌC
 *
 * Web component chỉ hiển thị bảng (view `si/vch/website.blade.php` không có nút
 * thêm/sửa/xoá). API đối xứng 1-1 nên chỉ đọc.
 *
 * ## ⚠️ Môi trường chưa cấu hình Magento
 *
 * `MAGENTO_*` env đang trống → API Magento lỗi (`Unable to parse URI: ////`).
 * Web hiện bắt lỗi và trả **200 + error message**; Query này cũng vậy — trả
 * collection rỗng thay vì ném 500, giống web.
 */
final class WebsiteQuery
{
    /**
     * Danh sách website kèm store view.
     *
     * @return Collection<int, object>
     */
    public function list(): Collection
    {
        try {
            $storeConfigs = Magento::store_configs()->get();

            $storeViews = Magento::store_views()->get()->map(static function ($storeView) use ($storeConfigs) {
                try {
                    $storeView->storeConfig = $storeConfigs->firstOrFail(
                        static fn ($storeConfig) => $storeConfig->code === $storeView->code
                    );
                } catch (\Throwable $th) {
                    // Bỏ qua nếu không có config — đồng bộ web.
                }

                return $storeView;
            });

            return Magento::store_websites()->get()->map(static function ($website) use ($storeViews) {
                $website->storeViews = $storeViews->filter(
                    static fn ($storeView) => $storeView->website_id === $website->id
                );

                return $website;
            });
        } catch (\Throwable $e) {
            // Web cũng bắt lỗi và hiển thị error message → trả rỗng, không 500.
            report($e);

            return collect();
        }
    }

    /**
     * Một website theo `code` — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $code): ?object
    {
        $target = trim($code);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list() as $row) {
            if (trim((string) $this->value($row, 'code')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Lỗi Magento (khi chưa cấu hình env) để controller báo được thân thiện.
     *
     * @return null|string
     */
    public function lastError(): ?string
    {
        try {
            Magento::store_websites()->get();

            return null;
        } catch (\Throwable $e) {
            return 'Không tải được website: ' . $e->getMessage();
        }
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
