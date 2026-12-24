<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Simba\StoredProcedures\AsSORptLaiLoHopDong02;

/**
 * Alias menu 06.20.89 — Báo cáo **tổng hợp** lãi lỗ theo hợp đồng.
 *
 * Dùng SP tổng hợp `asSORptLaiLoHopDong02` (14 cột, 1 dòng) thay vì SP chi tiết
 * `asSORptLaiLoHopDong` của menu 06.20.47.
 */
class Sorptlailo062089 extends Sorptlailo
{
    protected function spClass(): string
    {
        return AsSORptLaiLoHopDong02::class;
    }
}
