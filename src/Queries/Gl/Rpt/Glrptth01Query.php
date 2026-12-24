<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptTH01;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Glrptth01` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Rpt\Glrptth01` (extends `AbstractReport`) và API
 * `Api\V1\Gl\Rpt\Glrptth01Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay_ct1`→`pngay_ct1`, `ngay_ct2`→`pngay_ct2`, `ma_ct`→`pma_ct`, `tk`→`ptk`, `tk_du`→`ptk_du`, `ma_plkh1`→`pma_plkh1`, `ma_plkh2`→`pma_plkh2`, `ma_plkh3`→`pma_plkh3`, `ma_kh`→`pma_kh`, `so_ct1`→`pso_ct1`, `so_ct2`→`pso_ct2`, `ma_nt`→`pma_nt`, `ma_hd`→`pma_hd`, `ma_phi`→`pma_phi`, `dien_giai`→`pdien_giai`, `ma_bp`→`pma_bp`, `ma_spct`→`pma_spct`, `ma_lo`→`pma_lo`
 *
 * Nguồn dữ liệu: `AsGLRptTH01`.
 */
final class Glrptth01Query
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

        return AsGLRptTH01::call([
            'pma_cty' => $companyCode,
            'pngay_ct1' => $this->val($q, 'ngay_ct1'),
            'pngay_ct2' => $this->val($q, 'ngay_ct2'),
            'pma_ct' => $this->val($q, 'ma_ct'),
            'ptk' => $this->val($q, 'tk'),
            'ptk_du' => $this->val($q, 'tk_du'),
            'pma_plkh1' => $this->val($q, 'ma_plkh1'),
            'pma_plkh2' => $this->val($q, 'ma_plkh2'),
            'pma_plkh3' => $this->val($q, 'ma_plkh3'),
            'pma_kh' => $this->val($q, 'ma_kh'),
            'pso_ct1' => $this->val($q, 'so_ct1'),
            'pso_ct2' => $this->val($q, 'so_ct2'),
            'pma_nt' => $this->val($q, 'ma_nt'),
            'pma_hd' => $this->val($q, 'ma_hd'),
            'pma_phi' => $this->val($q, 'ma_phi'),
            'pdien_giai' => $this->val($q, 'dien_giai'),
            'pma_bp' => $this->val($q, 'ma_bp'),
            'pma_spct' => $this->val($q, 'ma_spct'),
            'pma_lo' => $this->val($q, 'ma_lo'),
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