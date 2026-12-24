<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Po\Dict;

use Diepxuan\Catalog\Http\Livewire\So\Dict\Sodmhttt as BaseSodmhttt;

/**
 * Task 068 — Danh mục hình thức thanh toán (PO), menu 10.90.02.
 * Dùng chung bảng `SiDmHttt` + SP asSIGet/Ins/Upd/DelDMHTTT, lọc pModuleid='PO'.
 */
class Podmhttt extends BaseSodmhttt
{
    protected string $moduleId = 'PO';

    protected function moduleTitle(): string
    {
        return 'Hình thức thanh toán - Mua hàng';
    }
}
