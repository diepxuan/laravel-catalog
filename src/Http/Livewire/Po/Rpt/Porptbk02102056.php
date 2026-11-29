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
 * Bảng kê phiếu xuất trả lại nhà cung cấp nhóm theo chỉ tiêu — menu 10.20.56.
 *
 * Cung DLL PORptBK02 voi Porptbk02 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai phieu loc (ma_mau 08 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   po.rpt.porptbk02102056
 */
class Porptbk02102056 extends Porptbk02
{
    /** loai phieu loc — sysReportInfo.par0 cua mau 08. */
    public ?string $pMa_ct = 'PO5';
}
