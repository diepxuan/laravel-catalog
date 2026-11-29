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
 * Tổng hợp hóa đơn dịch vụ — menu 06.20.68.
 *
 * Cung DLL SORptTH01 voi Sorptth01 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai phieu loc (ma_mau 05 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   so.rpt.sorptth01062068
 */
class Sorptth01062068 extends Sorptth01
{
    /** loai phieu loc — sysReportInfo.par0 cua mau 05. */
    public ?string $pMa_ct = 'SO5';
}
