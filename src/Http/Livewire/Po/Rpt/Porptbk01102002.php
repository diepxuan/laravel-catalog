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
 * Bảng kê hóa đơn mua hàng trong nước — menu 10.20.02.
 *
 * Alias cua Porptbk01 de route name khop metadata
 * (`po.rpt.porptbk01102002` — sinh hau to vi 5 menu cung DLL PORptBK01).
 *
 * Nguon mapping: sysReportInfo menu 10.20.02, mau 04 (isdefault=1) -> par0=PO3.
 */
class Porptbk01102002 extends Porptbk01
{
    /** Loai phieu mac dinh — sysReportInfo.par0 cua mau 04. */
    public ?string $pMa_ct = 'PO3';
}
