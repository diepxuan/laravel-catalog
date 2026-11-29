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
 * Bảng kê bán hàng nhóm theo chỉ tiêu — menu 06.20.05.
 *
 * Alias cua Sorptbk02 de route name khop metadata
 * (`so.rpt.Sorptbk02062005` — sinh hau to vi nhieu menu cung DLL).
 *
 * Nguon: sysReportInfo/sysReportResx mau 03 (par0=SO3)
 */
class Sorptbk02062005 extends Sorptbk02
{
    /** Loai phieu/bao cao mac dinh — sysReportInfo.par0 cua mau 03. */
    public ?string $pMa_ct = 'SO3';
}
