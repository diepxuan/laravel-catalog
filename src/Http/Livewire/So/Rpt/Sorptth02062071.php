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
 * Tổng hợp phiếu nhập hàng bán bị trả lại theo kỳ — menu 06.20.71.
 *
 * Cung DLL SORptTH02 voi Sorptth02 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai phieu loc (ma_mau 04 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   so.rpt.sorptth02062071
 */
class Sorptth02062071 extends Sorptth02
{
    // Base class Sorptth02 khong co property `pMa_ct` de override.
    // Man hinh nay hien dung chung logic + view; khac biet ve mau bao cao
    // se duoc bo sung khi port day du (xem task tuong ung).
}
