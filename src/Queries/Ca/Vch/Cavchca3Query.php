<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Ca\Vch;

use Diepxuan\Catalog\Models\Simba\CaCt1;
use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC03;
use Illuminate\Support\Collection;

/**
 * Đọc **BÁO CÓ** `CAVchCA3` — READ-ONLY, menu `04.10.06`.
 *
 * Web `Ca\Vch\Cavchca3` dùng `GlCt::getGLRptNKC03` (SP `asGLRptNKC03`) với
 * `pTk_List='112'`. Task 611: lưới danh sách bỏ 2 cột sai `tk_no`/`tk_du`,
 * chỉ còn `TK`. Chi tiết phiếu lưu ở `CACT1` (model `CaCt1`).
 */
final class Cavchca3Query
{
    use ResolvesCompany;

    /**
     * Danh sách báo có.
     *
     * @param array<string, mixed> $q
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
            'pTk_List'   => (string) ($q['tk_list'] ?? '112'),
            'pTkdu_List' => (string) ($q['tkdu_list'] ?? ''),
            'pMa_Bp'     => (string) ($q['ma_bp'] ?? ''),
            'pMa_Nt'     => (string) ($q['ma_nt'] ?? 'VND'),
        ]);
    }

    /**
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
     * Chi tiết báo có (CACT1) theo `stt_rec`.
     *
     * @return Collection<int, CaCt1>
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
