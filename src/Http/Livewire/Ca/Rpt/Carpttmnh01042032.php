<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Ca\Rpt;

/**
 * Sổ kế toán chi tiết quỹ tiền mặt — menu 04.20.32.
 *
 * Cung DLL CARptTMNH01 voi Carpttmnh01 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac ma_mau chon mau bao cao (ma_mau - — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   ca.rpt.carpttmnh01042032
 */
class Carpttmnh01042032 extends Carpttmnh01
{
    // Base class Carpttmnh01 khong co property `pMa_mau` de override.
    // Man hinh nay hien dung chung logic + view; khac biet ve mau bao cao
    // se duoc bo sung khi port day du (xem task tuong ung).
}
