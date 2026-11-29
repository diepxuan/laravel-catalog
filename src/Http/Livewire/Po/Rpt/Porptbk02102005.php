<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Po\Rpt;

/**
 * Bảng kê mua hàng nhóm theo chỉ tiêu — menu 10.20.05.
 *
 * Alias cua Porptbk02 de route name khop metadata
 * (`po.rpt.Porptbk02102005` — sinh hau to vi nhieu menu cung DLL).
 *
 * Nguon: sysReportInfo/sysReportResx mau 04 (par0=PO3)
 */
class Porptbk02102005 extends Porptbk02
{
    /** Loai phieu/bao cao mac dinh — sysReportInfo.par0 cua mau 04. */
    public ?string $pMa_ct = 'PO3';
}
