<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Rpt;

use Diepxuan\Catalog\Http\Livewire\So\Rpt\Arrptbccn03 as BaseArrptbccn03;

/**
 * Alias menu 10.30.20 — Tổng hợp số dư công nợ một tài khoản.
 * Dùng chung SP + view với So\Rpt\Arrptbccn03.
 */
class Arrptbccn03103020 extends BaseArrptbccn03
{
    /** Mẫu báo cáo — UI-only (SP asARRptBCCN03 KHÔNG có tham số mẫu);
     * khớp sysReportInfo.ma_mau = 01. */
    public ?string $pMau = '01';
}
