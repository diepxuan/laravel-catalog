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
 * Tổng hợp mua hàng — menu 10.20.08.
 *
 * Alias cua Porptth01 de route name khop metadata
 * (`po.rpt.Porptth01102008` — sinh hau to vi nhieu menu cung DLL).
 *
 * Nguon: sysReportInfo/sysReportResx mau 04 (par0=PO3)
 */
class Porptth01102008 extends Porptth01
{
    /** Loai phieu/bao cao mac dinh — sysReportInfo.par0 cua mau 04. */
    /** Mẫu báo cáo (sysReportInfo.ma_mau = '04'). */
    public ?string $pMau = '04';

    public ?string $pMa_ct = 'PO3';
}
