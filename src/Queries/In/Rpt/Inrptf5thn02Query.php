<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptF5THN02;
use Illuminate\Support\Collection;

/**
 * Đọc F5 TỔNG HỢP HÀNG NHẬP KHO HAI CHỈ TIÊU `INRptF5THN02` — READ-ONLY.
 *
 * Web `In\Rpt\Inrptf5thn02`, SP `asINRptF5THN02` (27 tham số).
 * Task 492: port F5.
 */
final class Inrptf5thn02Query
{
    use ResolvesCompany;

    /**
     * @param array<string, mixed> $q
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $v = static fn (string $k, string $d = ''): string => isset($q[$k]) && '' !== trim((string) $q[$k])
            ? trim((string) $q[$k])
            : $d;

        return AsINRptF5THN02::call([
            'pMa_cty'        => $companyCode,
            'pNgay1'         => $v('ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2'         => $v('ngay2', now()->toDateString()),
            'pGroup'         => $v('group', 'MA_KH'),
            'pDetail'        => $v('detail', 'MA_VT'),
            'pMa_kh'         => $v('ma_kh'),
            'pMa_NhKH'       => $v('ma_nhkh'),
            'pMa_PLKH1'      => $v('ma_plkh1'),
            'pMa_PLKH2'      => $v('ma_plkh2'),
            'pMa_PLKH3'      => $v('ma_plkh3'),
            'pLoai_pn'       => $v('loai_pn'),
            'pMa_Hd'         => $v('ma_hd'),
            'pMa_vt'         => $v('ma_vt'),
            'pMa_kho'        => $v('ma_kho'),
            'pMa_vitri'      => $v('ma_vitri'),
            'pMa_bp'         => $v('ma_bp'),
            'pMa_spct'       => $v('ma_spct'),
            'pTk_VT'         => $v('tk_vt'),
            'pTk_Du'         => $v('tk_du'),
            'pNhom_VT'       => $v('nhom_vt'),
            'pPSDC'          => $v('psdc'),
            'pMa_dangnx'     => $v('ma_dangnx'),
            'pMa_NT'         => $v('ma_nt'),
            'pDVT'           => $v('dvt'),
            'pLoai_gd'       => $v('loai_gd'),
            'pGroup_Value'   => $v('group_value'),
            'pDetail_Value'  => $v('detail_value'),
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
}
