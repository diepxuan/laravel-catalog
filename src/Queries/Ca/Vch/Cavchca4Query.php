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

use Diepxuan\Catalog\Models\Simba\CaCt2;
use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC03;
use Illuminate\Support\Collection;

/**
 * Đọc **BÁO CÁO TIỀN MẶT THU** `CAVchCA1` — **READ-ONLY** (danh sách chứng từ).
 *
 * TẦNG DÙNG CHUNG — web `Ca\Vch\Cavchca4` và API
 * `Api\V1\Ca\Vch\Cavchca4Controller` đều gọi `asGLRptNKC03`.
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
 * ## ⚠️ Web CÓ ghi (tạo/sửa/xoá phiếu báo nợ)
 *
 * `Cavchca4Edit` gọi `AsCAInsPH2` / `AsCAUpdPH2` / `AsCADelPH2` +
 * `AsCAInsCT2` / `AsCADelCT2` + `AsProcessCT`, có guard `KhoaSo`. API này **chỉ
 * mở phần đọc** (danh sách) — phần ghi chưa expose (xem docs/tasks/api/030.md).
 *
 * Nguồn dữ liệu: `asGLRptNKC03`.
 */
final class Cavchca4Query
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
            'pTkdu_List' => (string) ($q['tkdu_list'] ?? '112'),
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
     * Chi tiết phiếu báo nợ (CACT2) theo `stt_rec` — task 610.
     *
     * @return Collection<int, \Diepxuan\Catalog\Models\Simba\CaCt2>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return CaCt2::query()
            ->where('ma_cty', $companyCode)
            ->where('stt_rec', trim($sttRec))
            ->orderBy('stt_rec0')
            ->get();
    }
}
