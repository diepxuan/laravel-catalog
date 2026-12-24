<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBK01;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Glrptbk01` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Rpt\Glrptbk01` (extends `AbstractReport`) và API
 * `Api\V1\Gl\Rpt\Glrptbk01Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay_ct1`→`pngay_ct1`, `ngay_ct2`→`pngay_ct2`, `so_ct1`→`pso_ct1`, `so_ct2`→`pso_ct2`, `tk`→`ptk`, `no_co`→`pNo_co`, `tk_du`→`ptk_du`, `ma_kh`→`pma_kh`, `ma_nhkh`→`pMa_Nhkh`, `ma_bp`→`pma_bp`, `ma_phi`→`pma_phi`, `ma_hd`→`pma_hd`, `ma_ku`→`pma_ku`, `ma_spct`→`pma_spct`, `ma_lo`→`pma_lo`, `ma_ct`→`pma_ct`, `dien_giai`→`pdien_giai`, `ma_nt`→`pma_nt`
 *
 * Nguồn dữ liệu: `AsGLRptBK01`.
 */
final class Glrptbk01Query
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

        return AsGLRptBK01::call([
            'pma_cty' => $companyCode,
            'pngay_ct1' => $this->val($q, 'ngay_ct1'),
            'pngay_ct2' => $this->val($q, 'ngay_ct2'),
            'pso_ct1' => $this->val($q, 'so_ct1'),
            'pso_ct2' => $this->val($q, 'so_ct2'),
            'ptk' => $this->val($q, 'tk'),
            'pNo_co' => $this->val($q, 'no_co'),
            'ptk_du' => $this->val($q, 'tk_du'),
            'pma_kh' => $this->val($q, 'ma_kh'),
            'pMa_Nhkh' => $this->val($q, 'ma_nhkh'),
            'pma_bp' => $this->val($q, 'ma_bp'),
            'pma_phi' => $this->val($q, 'ma_phi'),
            'pma_hd' => $this->val($q, 'ma_hd'),
            'pma_ku' => $this->val($q, 'ma_ku'),
            'pma_spct' => $this->val($q, 'ma_spct'),
            'pma_lo' => $this->val($q, 'ma_lo'),
            'pma_ct' => $this->val($q, 'ma_ct'),
            'pdien_giai' => $this->val($q, 'dien_giai'),
            'pma_nt' => $this->val($q, 'ma_nt'),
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