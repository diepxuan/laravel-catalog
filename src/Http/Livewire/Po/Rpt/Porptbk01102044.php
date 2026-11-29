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
 * Bảng kê phiếu xuất trả lại nhà cung cấp — menu 10.20.44.
 *
 * Cung DLL PORptBK01 voi Porptbk01, nhung LA MOT MAN HINH NGHIEP VU KHAC:
 *   - mau bao cao (ma_mau) khac  -> cot/format khac
 *   - pMa_ct mac dinh khac       -> loc loai chung tu khac
 *
 * Nguon mapping (sysReportInfo menu 10.20.02, mau tuong ung):
 *   ma_mau -> par0 = pMa_ct
 *
 * Chi khac base o pMa_ct mac dinh; toan bo logic + view dung chung.
 */
class Porptbk01102044 extends Porptbk01
{
    /**
     * Loai phieu mac dinh — lay tu sysReportInfo.par0 cua mau tuong ung.
     *
     * Menu 10.20.02 mau 04 -> PO3 | 10.20.35 mau 05 -> PO7
     *      10.20.38 mau 06 -> PO6 | 10.20.41 mau 07 -> PO4
     *      10.20.44 mau 08 -> PO5
     */
    public ?string $pMa_ct = 'PO5';
}
