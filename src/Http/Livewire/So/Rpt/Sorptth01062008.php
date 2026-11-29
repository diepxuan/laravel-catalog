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
 * Tổng hợp bán hàng — menu 06.20.08.
 *
 * Alias cua Sorptth01 de route name khop metadata
 * (`so.rpt.Sorptth01062008` — sinh hau to vi nhieu menu cung DLL).
 *
 * Nguon: sysReportInfo/sysReportResx mau 03 (par0=SO3)
 */
class Sorptth01062008 extends Sorptth01
{
    /** Loai phieu/bao cao mac dinh — sysReportInfo.par0 cua mau 03. */
    public ?string $pMa_ct = 'SO3';
}
