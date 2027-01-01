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
 * Tổng hợp hóa đơn mua hàng nhập khẩu — menu 10.20.59.
 *
 * Cung DLL PORptTH01 voi Porptth01 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai phieu loc (ma_mau 05 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   po.rpt.porptth01102059
 */
class Porptth01102059 extends Porptth01
{
    /** loai phieu loc — sysReportInfo.par0 cua mau 05. */
    /** Mẫu báo cáo (sysReportInfo.ma_mau = '05'). */
    public ?string $pMau = '05';

    public ?string $pMa_ct = 'PO7';
}
