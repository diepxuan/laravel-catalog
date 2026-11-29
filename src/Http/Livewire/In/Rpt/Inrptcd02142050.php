<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

/**
 * Báo cáo tồn kho (in số lượng) — menu 14.20.50.
 *
 * Cung DLL INRptCD02 voi Inrptcd02 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai bao cao (ma_mau 02 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   in.rpt.inrptcd02142050
 */
class Inrptcd02142050 extends Inrptcd02
{
    // Base class Inrptcd02 khong co property `pLoai_bc` de override.
    // Man hinh nay hien dung chung logic + view; khac biet ve mau bao cao
    // se duoc bo sung khi port day du (xem task tuong ung).
}
