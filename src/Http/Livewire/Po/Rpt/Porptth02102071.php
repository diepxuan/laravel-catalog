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
 * Tổng hợp hóa đơn mua hàng nhập khẩu theo kỳ — menu 10.20.71.
 *
 * Cung DLL PORptTH02 voi Porptth02 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai phieu loc (ma_mau 05 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   po.rpt.porptth02102071
 */
class Porptth02102071 extends Porptth02
{
    /** loai phieu loc — sysReportInfo.par0 cua mau 05. */
    public ?string $pMa_ct = 'PO7';
}
