<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\So\Rpt\Arrptbccn01a as BaseArrptbccn01a;

/**
 * Alias menu 06.30.17 — Sổ chi tiết công nợ nhiều khách hàng.
 * Dùng chung SP + view với So\Rpt\Arrptbccn01a.
 */
class Arrptbccn01a063017 extends BaseArrptbccn01a
{
    /** Mau bao cao — UI-only (SP asARRptBCCN01a KHONG co tham so mau);
     * khop sysReportInfo.ma_mau = 01 ('02' = in lien tuc). */
    public ?string $pMau = '01';
}
