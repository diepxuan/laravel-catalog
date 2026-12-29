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
use Diepxuan\Simba\StoredProcedures\AsPOGetCT3;
use Diepxuan\Simba\StoredProcedures\AsPOFilt3;
use Illuminate\Support\Collection;

/**
 * Đọc **HOÁ ĐƠN MUA HÀNG NHẬP KHẨU** `POVchPO3` — **READ-ONLY**, menu `10.10.17`.
 *
 * TẦNG DÙNG CHUNG — web `Po\Vch\Povchpo3` (alias `extends Povchpo3`) và API
 * `Api\V1\Po\Vch\Povchpo3Controller` đều đọc cùng SP `asPOFilt3`.
 *
 * ## ⚠️ Cùng bảng `PoPh3`/`PoCt3` — khác `ma_ct = 'PO7'`
 *
 * `Povchpo3::MA_CT = 'PO7'` (Povchpo3 là `PO3`). Query lọc `ma_ct='PO3'`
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
 * | `asPOFilt3` (`ma_ct='PO3'`) | **2** (cty 001) |
 * | `asPOGetCT3` (chi tiết) | theo phiếu |
 *
 * Nguồn dữ liệu: `asPOFilt3` (pKeyPh, pKeyCt) + `asPOGetCT3` (pMa_cty, pStt_rec, pStruct).
 *
 * Task 603: detail bo sung ton_kho (leftJoin Indmvt) + gia0/tien0/cp/ts_gtgt/thue_gtgt.
 */
class Povchpo3Query
{
    use ResolvesCompany;

    /** Mã chứng từ cố định — đồng bộ web `Povchpo3::MA_CT`. */
    public const MA_CT = 'PO3';

    /**
     * Danh sách hoá đơn mua hàng nhập khẩu.
     *
     * @param null|string $search Số CT / số HĐ / mã KH
     * @param null|string $maKh   Prefix theo `ma_kh`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maKh = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsPOFilt3::call([
            'pKeyPh' => AsPOFilt3::keyPh(
                $companyCode,
                static::MA_CT,
                null,
                null,
                $maKh,
                $search,
            ),
            'pKeyCt' => AsPOFilt3::keyCt($companyCode),
        ]);
    }

    /**
     * Một phiếu theo `stt_rec` — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findBySttRec(string $sttRec, ?string $maCty = null): ?object
    {
        $target = trim($sttRec);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list(null, null, $maCty) as $row) {
            if (trim((string) $this->value($row, 'stt_rec')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Chi tiết hoá đơn mua hàng nhập khẩu.
     *
     * @return Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $rows = AsPOGetCT3::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pStruct'  => '0',
        ]);

        // Task 603: bo sung ton_kho tu Indmvt (asPOFilt3 CT tra ton_kho; SP chi
        // tiet co the khong co) - dung nguon web Povchpo3.
        $maVts = $rows->pluck('ma_vt')->filter()->unique()->values()->all();
        if (!empty($maVts)) {
            $ton = \Illuminate\Support\Facades\DB::connection('sqlsrv')
                ->table('Indmvt')
                ->where('ma_cty', $companyCode)
                ->whereIn('ma_vt', $maVts)
                ->pluck('ton_kho', 'ma_vt');

            $rows = $rows->map(static function ($r) use ($ton): object {
                if (!property_exists($r, 'ton_kho') && !isset($r->ton_kho)) {
                    $r->ton_kho = (float) ($ton[$r->ma_vt] ?? 0);
                }

                return $r;
            });
        }

        return $rows;
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
