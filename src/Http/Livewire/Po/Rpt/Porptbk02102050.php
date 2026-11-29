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
 * Bảng kê hóa đơn mua hàng dịch vụ nhóm theo chỉ tiêu — menu 10.20.50.
 *
 * Cung DLL PORptBK02 voi Porptbk02 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai phieu loc (ma_mau 06 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   po.rpt.porptbk02102050
 */
class Porptbk02102050 extends Porptbk02
{
    /** loai phieu loc — sysReportInfo.par0 cua mau 06. */
    public ?string $pMa_ct = 'PO6';
}
