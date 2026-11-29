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
 * Báo cáo phân tích chỉ tiêu tài chính — menu 02.60.23.
 *
 * Cung DLL GLRptBCPT08 voi Glrptbcpt08 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac ma_mau chon mau bao cao (ma_mau 01 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   gl.rpt.glrptbcpt08026023
 */
class Glrptbcpt08026023 extends Glrptbcpt08
{
    // Base class Glrptbcpt08 khong co property `pMa_mau` de override.
    // Man hinh nay hien dung chung logic + view; khac biet ve mau bao cao
    // se duoc bo sung khi port day du (xem task tuong ung).
}
