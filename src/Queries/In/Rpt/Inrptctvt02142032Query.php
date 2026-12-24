<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptCTVT02;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Inrptctvt02142032` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `In\Rpt\Inrptctvt02142032` (extends `AbstractReport`) và API
 * `Api\V1\In\Rpt\Inrptctvt02142032Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay1`→`pNgay1`, `ngay2`→`pNgay2`, `ma_vt`→`pMa_vt`, `tk_vt`→`pTk_vt`, `ma_nhvt`→`pMa_nhvt`, `ma_kho`→`pMa_kho`, `ma_vitri`→`pMa_vitri`, `dvt`→`pDVT`, `psdc`→`pPSDC`, `ngoai_te`→`pNgoai_te`, `mau_bc`→`pMau_bc`, `ma_nt`→`pMa_nt`
 *
 * Nguồn dữ liệu: `AsINRptCTVT02`.
 */
final class Inrptctvt02142032Query
{
    use ResolvesCompany;

    /**
     * Danh sách dòng báo cáo.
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

        return AsINRptCTVT02::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1'),
            'pNgay2' => $this->val($q, 'ngay2'),
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pTk_vt' => $this->val($q, 'tk_vt'),
            'pMa_nhvt' => $this->val($q, 'ma_nhvt'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_vitri' => $this->val($q, 'ma_vitri'),
            'pDVT' => $this->val($q, 'dvt'),
            'pPSDC' => $this->val($q, 'psdc'),
            'pNgoai_te' => $this->val($q, 'ngoai_te'),
            'pMau_bc' => $this->val($q, 'mau_bc'),
            'pMa_nt' => $this->val($q, 'ma_nt'),
        ]);
    }
    /**
     * Tên cột của dòng đầu — báo cáo trả cột động.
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
     * Gia tri loc: null neu khong truyen/rong (web gui null -> SP bo qua dieu kien).
     */
    private function val(array $q, string $key): ?string
    {
        if (!isset($q[$key])) {
            return null;
        }

        $value = trim((string) $q[$key]);

        return '' === $value ? null : $value;
    }
}