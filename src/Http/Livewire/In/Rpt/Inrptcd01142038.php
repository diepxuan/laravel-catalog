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
 * Nhập xuất tồn: Cộng theo phân loại 1/2/3 — menu 14.20.38.
 *
 * Cung DLL INRptCD01 voi Inrptcd01 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai bao cao (ma_mau 03 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   in.rpt.inrptcd01142038
 */
class Inrptcd01142038 extends Inrptcd01
{
    /** loai bao cao — mau 03 (par0 rong trong sysReportInfo). */
    public string $pLoai_bc = '3';
}
