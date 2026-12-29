<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Po\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;

/**
 * Đọc **HOÁ ĐƠN MUA HÀNG NHẬP KHẨU** `POVchPO7` — **READ-ONLY**, menu `10.10.17`.
 *
 * TẦNG DÙNG CHUNG — web `Po\Vch\Povchpo7` (alias `extends Povchpo3`) và API
 * `Api\V1\Po\Vch\Povchpo7Controller` đều đọc cùng SP `asPOFilt3`.
 *
 * ## ⚠️ Cùng bảng `PoPh3`/`PoCt3` — khác `ma_ct = 'PO7'`
 *
 * `Povchpo7::MA_CT = 'PO7'` (Povchpo3 là `PO3`). Query lọc `ma_ct='PO7'`
 * trong `@pKeyPh` — **2 dòng** (cty 001, kỳ 2021–2022).
 *
 * ## ⚠️ `asPOFilt3` nhận SQL WHERE fragment — KHÔNG truyền thô
 *
 * Query dựng WHERE qua `AsPOFilt3::keyPh()` (escape quote) — **KHÔNG** cho
 * client truyền WHERE thô.
 *
 * ## Dữ liệu thật
 *
 * | SP | Số dòng |
 * |---|---:|
 * | `asPOFilt3` (`ma_ct='PO7'`) | **2** (cty 001) |
 * | `asPOGetCT3` (chi tiết) | theo phiếu |
 *
 * Nguồn dữ liệu: `asPOFilt3` (pKeyPh, pKeyCt) + `asPOGetCT3` (pMa_cty, pStt_rec, pStruct).
 */
class Povchpo7Query extends Povchpo3Query
{
    /** Mã chứng từ PO7 (nhập khẩu) — khác PO3 (trong nước). */
    public const MA_CT = 'PO7';

    /**
     * Chi tiết hoá đơn mua hàng nhập khẩu — `asPOGetCT3` (dùng chung SP với PO3).
     *
     * Ghi đè để giữ đầy đủ method `details()` cho controller/route PO7; logic
     * giống hệt base (SP tự lọc theo stt_rec), không cần ton_kho Indmvt riêng
     * vì asPOFilt3/asPOGetCT3 nhóm PO7 đã có tồn.
     *
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): \Illuminate\Support\Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return \Diepxuan\Simba\StoredProcedures\AsPOGetCT3::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pStruct'  => '0',
        ]);
    }
}
