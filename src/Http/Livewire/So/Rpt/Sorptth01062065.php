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
 * Tổng hợp phiếu nhập hàng bán bị trả lại — menu 06.20.65.
 *
 * Cung DLL SORptTH01 voi Sorptth01 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai phieu loc (ma_mau 04 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   so.rpt.sorptth01062065
 */
class Sorptth01062065 extends Sorptth01
{
    /** loai phieu loc — sysReportInfo.par0 cua mau 04. */
    public ?string $pMa_ct = 'SO4';
}
