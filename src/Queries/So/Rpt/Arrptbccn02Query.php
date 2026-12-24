<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN02;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Arrptbccn02` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `So\Rpt\Arrptbccn02` (extends `AbstractReport`) và API
 * `Api\V1\So\Rpt\Arrptbccn02Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay1`→`pNgay1`, `ngay2`→`pNgay2`, `tk`→`pTk`, `ma_kh`→`pMa_kh`, `ma_plkh1`→`pMa_plkh1`, `ma_plkh2`→`pMa_plkh2`, `ma_plkh3`→`pMa_plkh3`, `ma_nt`→`pMa_nt`, `group1`→`pGroup1`, `group2`→`pGroup2`, `group3`→`pGroup3`
 *
 * Nguồn dữ liệu: `AsARRptBCCN02`.
 */
final class Arrptbccn02Query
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

        return AsARRptBCCN02::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1'),
            'pNgay2' => $this->val($q, 'ngay2'),
            'pTk' => $this->val($q, 'tk'),
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pMa_plkh1' => $this->val($q, 'ma_plkh1'),
            'pMa_plkh2' => $this->val($q, 'ma_plkh2'),
            'pMa_plkh3' => $this->val($q, 'ma_plkh3'),
            'pMa_nt' => $this->val($q, 'ma_nt'),
            'pGroup1' => $this->val($q, 'group1'),
            'pGroup2' => $this->val($q, 'group2'),
            'pGroup3' => $this->val($q, 'group3'),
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