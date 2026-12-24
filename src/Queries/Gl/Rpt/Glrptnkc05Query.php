<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC05;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Glrptnkc05` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Rpt\Glrptnkc05` (extends `AbstractReport`) và API
 * `Api\V1\Gl\Rpt\Glrptnkc05Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay_ct1`→`pNgay_Ct1`, `ngay_ct2`→`pNgay_Ct2`, `ds_tk_pt`→`pDs_Tk_pt`, `ds_tk_hh`→`pDs_Tk_hh`, `ds_tk_nvl`→`pDs_Tk_Nvl`, `ds_tk_khac`→`pDs_Tk_khac`, `ma_nt`→`pMa_Nt`
 *
 * Nguồn dữ liệu: `AsGLRptNKC05`.
 */
final class Glrptnkc05Query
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

        return AsGLRptNKC05::call([
            'pMa_Cty' => $companyCode,
            'pNgay_Ct1' => $this->val($q, 'ngay_ct1'),
            'pNgay_Ct2' => $this->val($q, 'ngay_ct2'),
            'pDs_Tk_pt' => $this->val($q, 'ds_tk_pt'),
            'pDs_Tk_hh' => $this->val($q, 'ds_tk_hh'),
            'pDs_Tk_Nvl' => $this->val($q, 'ds_tk_nvl'),
            'pDs_Tk_khac' => $this->val($q, 'ds_tk_khac'),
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
