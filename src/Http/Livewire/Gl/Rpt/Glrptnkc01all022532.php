<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

/**
 * Sổ cái (In tất cả) — menu 02.25.32.
 *
 * Cung DLL GLRptNKC01All voi Glrptnkc01all nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac ma_mau chon mau bao cao (ma_mau 02 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   gl.rpt.glrptnkc01all022532
 */
class Glrptnkc01all022532 extends Glrptnkc01all
{
    // Base class Glrptnkc01all khong co property `pMa_mau` de override.
    // Man hinh nay hien dung chung logic + view; khac biet ve mau bao cao
    // se duoc bo sung khi port day du (xem task tuong ung).
}
