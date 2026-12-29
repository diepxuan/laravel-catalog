<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Ca\Vch;

use Diepxuan\Catalog\Models\Simba\CaCt1;
use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC03;
use Illuminate\Support\Collection;

/**
 * Đọc **BÁO CÁO TIỀN MẶT THU** `CAVchCA1` — **READ-ONLY** (danh sách chứng từ).
 *
 * TẦNG DÙNG CHUNG — web `Ca\Vch\Cavchca1` và API
 * `Api\V1\Ca\Vch\Cavchca1Controller` đều gọi `asGLRptNKC03`.
 *
 * ## 7 tham số SP (từ `GlCt::getGLRptNKC03`)
 *
 * | Query | SP param |
 * |---|---|
 * | `ngay_ct1` | `pNgay_Ct1` |
 * | `ngay_ct2` | `pNgay_Ct2` |
 * | `tk_list` | `pTk_List` |
 * | `tkdu_list` | `pTkdu_List` |
 * | `ma_bp` | `pMa_Bp` |
 * | `ma_nt` | `pMa_Nt` |
 * | `ma_cty` | `pMa_Cty` |
 *
 * Web chỉ có 1 nút "Thực hiện" (`submit`) — không thêm/sửa/xoá. API chỉ đọc.
 *
 * Nguồn dữ liệu: `asGLRptNKC03`.
 */
final class Cavchca1Query
{
    use ResolvesCompany;

    /**
     * Danh sách dòng.
     *
     * @param array<string, mixed> $q     Bộ lọc từ request
     * @param null|string          $maCty
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsGLRptNKC03::call([
            'pMa_Cty'    => $companyCode,
            'pNgay_Ct1'  => (string) ($q['ngay_ct1'] ?? now()->startOfMonth()->toDateString()),
            'pNgay_Ct2'  => (string) ($q['ngay_ct2'] ?? now()->toDateString()),
            'pTk_List'   => (string) ($q['tk_list'] ?? ''),
            'pTkdu_List' => (string) ($q['tkdu_list'] ?? ''),
            'pMa_Bp'     => (string) ($q['ma_bp'] ?? ''),
            'pMa_Nt'     => (string) ($q['ma_nt'] ?? 'VND'),
        ]);
    }

    /**
     * Tên cột của dòng đầu.
     *
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        if (null === $first) {
            return [];
        }

        return array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    /**
     * Chi tiết phiếu thu (CACT1) theo `stt_rec` — task 608.
     *
     * Web `Ca\Vch\Cavchca1Edit` đọc `CaCt1::where('stt_rec', ...)`; API đối xứng.
     *
     * @return Collection<int, \Diepxuan\Catalog\Models\Simba\CaCt1>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return CaCt1::query()
            ->where('ma_cty', $companyCode)
            ->where('stt_rec', trim($sttRec))
            ->orderBy('stt_rec0')
            ->get();
    }
}
