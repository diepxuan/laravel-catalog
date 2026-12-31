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
    /**
     * ⚠️ `sysReportInfo` menu 04.20.32 ("Sổ kế toán chi tiết quỹ tiền mặt",
     * `ma_mau=02`) trỏ tới **`asCARptTMNH01a`**, nhưng `OBJECT_DEFINITION` của
     * SP này **KHÔNG có câu SELECT nào** (0 SELECT, chỉ 3 INSERT) → không trả
     * result set → `ProcedureCaller` lỗi *"The active result for the query
     * contains no fields"*.
     *
     * → Alias giữ **`asCARptTMNH01`** (cùng họ, 463 dòng kỳ 01/2026) như
     *   `Carpttmnh01`; xem task doc 032-038.
     */
    public ?string $pMau = '02';
}
