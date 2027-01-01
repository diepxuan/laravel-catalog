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
 * Nhập xuất tồn: Số lượng - cộng theo nhóm — menu 14.20.35.
 *
 * Cung DLL INRptCD01 voi Inrptcd01 nhung LA MOT MAN HINH NGHIEP VU KHAC:
 * cung base class, khac loai bao cao (ma_mau 02 — sysReportInfo/sysReportResx).
 *
 * Route name co hau to menuid vi nhieu menu cung DLL (task 358/372):
 *   in.rpt.inrptcd01142035
 */
class Inrptcd01142035 extends Inrptcd01
{
    /** loai bao cao — mau 02 (par0 rong trong sysReportInfo). */
    public string $pLoai_bc = '2';
}
