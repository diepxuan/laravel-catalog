<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC04;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Glrptnkc04` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Rpt\Glrptnkc04` (extends `AbstractReport`) và API
 * `Api\V1\Gl\Rpt\Glrptnkc04Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay_ct1`→`pNgay_Ct1`, `ngay_ct2`→`pNgay_ct2`, `ds_tk_pt`→`pDs_Tk_Pt`, `ds_tk_dt_hh`→`pDs_Tk_Dt_Hh`, `ds_tk_dt_tp`→`pDs_Tk_Dt_Tp`, `ds_tk_dt_dv`→`pDs_Tk_Dt_Dv`, `ma_nt`→`pMa_Nt`
 *
 * Nguồn dữ liệu: `AsGLRptNKC04`.
 */
final class Glrptnkc04Query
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

        return AsGLRptNKC04::call([
            'pMa_cty' => $companyCode,
            'pNgay_Ct1' => $this->val($q, 'ngay_ct1'),
            'pNgay_ct2' => $this->val($q, 'ngay_ct2'),
            'pDs_Tk_Pt' => $this->val($q, 'ds_tk_pt'),
            'pDs_Tk_Dt_Hh' => $this->val($q, 'ds_tk_dt_hh'),
            'pDs_Tk_Dt_Tp' => $this->val($q, 'ds_tk_dt_tp'),
            'pDs_Tk_Dt_Dv' => $this->val($q, 'ds_tk_dt_dv'),
            'pMa_Nt' => $this->val($q, 'ma_nt'),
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