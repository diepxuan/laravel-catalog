<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT02;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO BẢNG KÊ HÓA ĐƠN BÁN RA `GLRptBCT02` — READ-ONLY.
 *
 * Web `Gl\Rpt\Glrptbct02` (extends AbstractReport), SP `asGLRptBCT02`
 * 6 tham số: pMa_cty, pNgay1, pNgay2, pThue_suat, pTk, pTk_du.
 *
 * Task 293: rà soát ảnh SimbaERP + bổ sung mẫu/têu đề filter.
 */
final class Glrptbct02Query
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

        // pThue_suat la NUMERIC (web default int 0) -> khong truyen '' gay
        // loi "Error converting nvarchar to numeric".
        $thueSuat = isset($q['thue_suat']) && is_numeric($q['thue_suat'])
            ? (float) $q['thue_suat']
            : 0;

        return AsGLRptBCT02::call([
            'pMa_cty'    => $companyCode,
            'pNgay1'     => $this->val($q, 'ngay1'),
            'pNgay2'     => $this->val($q, 'ngay2'),
            'pThue_suat' => $thueSuat,
            'pTk'        => $this->val($q, 'tk'),
            'pTk_du'     => $this->val($q, 'tk_du'),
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
     * Task 616: SP report loc `(@p = '' OR col = @p)`; null lam mat dong chi
     * tiet -> mac dinh '' (tat ca) thay vi null.
     */
    private function val(array $q, string $key): string
    {
        if (!isset($q[$key])) {
            return '';
        }

        return trim((string) $q[$key]);
    }
}
