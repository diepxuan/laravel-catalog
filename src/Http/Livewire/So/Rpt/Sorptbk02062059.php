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
 * Bảng kê phiếu nhập hàng bán bị trả lại nhóm theo chỉ tiêu — menu 06.20.59.
 *
 * Cung DLL SORptBK02 voi Sorptbk02 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai phieu loc (ma_mau 04 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   so.rpt.sorptbk02062059
 */
class Sorptbk02062059 extends Sorptbk02
{
    /** loai phieu loc — sysReportInfo.par0 cua mau 04. */
    public ?string $pMa_ct = 'SO4';
}
