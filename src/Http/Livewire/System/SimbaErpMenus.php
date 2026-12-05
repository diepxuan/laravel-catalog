<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-05-16 00:28:07
 */

namespace Diepxuan\Catalog\Http\Livewire\System;

use Diepxuan\Catalog\Queries\System\MenuQuery;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Reusable SimbaERP sysMenu tree component.
 */
class SimbaErpMenus extends Component
{
    public string $search = '';

    protected MenuQuery $menuQuery;

    public function boot(MenuQuery $menuQuery): void
    {
        $this->menuQuery = $menuQuery;
    }

    /**
     * Danh sách phẳng menu SimbaERP theo thứ tự hiển thị.
     *
     * Dùng CHUNG `Queries\System\MenuQuery` với API `/api/v1/system/menu`
     * để sidebar web và app luôn khớp nhau (cùng dữ liệu, cùng URL Portal).
     *
     * Bao gồm cả menu `active = 0` — trạng thái thể hiện bằng chấm xanh/đỏ.
     *
     * @return Collection<int, object>
     */
    public function getTreeProperty(): Collection
    {
        return $this->menuQuery->flat($this->search);
    }

    /**
     * Tổng số menu (gồm cả menu đang tắt).
     */
    public function getTotalProperty(): int
    {
        return $this->menuQuery->stats()['total'];
    }

    /**
     * Số menu đang bật (active = 1) trên SimbaERP gốc.
     */
    public function getActiveCountProperty(): int
    {
        return $this->menuQuery->stats()['active'];
    }

    /**
     * Số menu đang tắt (active = 0) trên SimbaERP gốc.
     */
    public function getDisabledCountProperty(): int
    {
        return $this->menuQuery->stats()['disabled'];
    }

    public function getPortalRouteCountProperty(): int
    {
        return $this->menuQuery->stats()['mapped'];
    }

    public function getUnmappedContainerCountProperty(): int
    {
        return max(0, $this->total - $this->portalRouteCount);
    }

    public function render(): View
    {
        return view('catalog::system.simba-erp-menus');
    }
}
