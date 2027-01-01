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
 * Tổng hợp phiếu chi phí mua hàng — menu 10.20.65.
 *
 * Cung DLL PORptTH01 voi Porptth01 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai phieu loc (ma_mau 07 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   po.rpt.porptth01102065
 */
class Porptth01102065 extends Porptth01
{
    /** loai phieu loc — sysReportInfo.par0 cua mau 07. */
    /** Mẫu báo cáo (sysReportInfo.ma_mau = '07'). */
    public ?string $pMau = '07';

    public ?string $pMa_ct = 'PO4';
}
