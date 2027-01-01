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
 * Tổng hợp hóa đơn mua hàng dịch vụ — menu 10.20.62.
 *
 * Cung DLL PORptTH01 voi Porptth01 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai phieu loc (ma_mau 06 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   po.rpt.porptth01102062
 */
class Porptth01102062 extends Porptth01
{
    /** loai phieu loc — sysReportInfo.par0 cua mau 06. */
    /** Mẫu báo cáo (sysReportInfo.ma_mau = '06'). */
    public ?string $pMau = '06';

    public ?string $pMa_ct = 'PO6';
}
