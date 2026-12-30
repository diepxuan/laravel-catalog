<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\So\Rpt\Sorptbcpt04062023 as BaseParent;

/**
 * Báo cáo doanh số theo **nhân viên bán hàng** — menu 06.20.86
 * (`sysReportInfo` mau 02, `par0 = '02'`).
 *
 * Dùng chung SP `asSORptBCPT04` + view với `Sorptbcpt04062023`.
 * 🔑 `@pType = '02'` → SP `CASE @pType WHEN '02' THEN a.ma_nvkd ... ELSE a.ma_bp`.
 */
class Sorptbcpt04062086 extends BaseParent
{
    /** '02' = theo nhân viên bán hàng (menu 06.20.86). */
    public string $pType = '02';

    /** Tiêu đề báo cáo theo menu nhân viên. */
    public string $pTieu_de = 'BÁO CÁO DOANH SỐ THEO NHÂN VIÊN BÁN HÀNG';
}
