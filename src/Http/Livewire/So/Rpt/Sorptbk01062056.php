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
 * Bảng kê hóa đơn dịch vụ — menu 06.20.56.
 *
 * Cung DLL SORptBK01 voi Sorptbk01 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai phieu loc (ma_mau 05 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   so.rpt.sorptbk01062056
 */
class Sorptbk01062056 extends Sorptbk01
{
    /** loai phieu loc — sysReportInfo.par0 cua mau 05. */
    public ?string $pMa_ct = 'SO5';

    /** Mau bao cao — khop sysReportInfo.ma_mau = 05 (UI-only). */
    public ?string $pMau = '05';
}
