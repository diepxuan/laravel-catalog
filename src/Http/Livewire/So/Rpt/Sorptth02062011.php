<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

/**
 * Tổng hợp bán hàng theo kỳ — menu 06.20.11.
 *
 * Alias cua Sorptth02 de route name khop metadata
 * (`so.rpt.Sorptth02062011` — sinh hau to vi nhieu menu cung DLL).
 *
 * Nguon: sysReportInfo/sysReportResx mau 03
 */
class Sorptth02062011 extends Sorptth02
{
    /** Mau 03 — par0 rong trong sysReportInfo. */
    public ?string $pMa_ct = '';
}
