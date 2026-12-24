<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptF5TH01;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Glrptf5th01` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Rpt\Glrptf5th01` (extends `AbstractReport`) và API
 * `Api\V1\Gl\Rpt\Glrptf5th01Controller` đều gọi class này.
 *
 * ## ⚠️ SP trả **42.152 dòng** (dữ liệu cả năm)
 *
 * Web giới hạn **300 dòng** hiển thị để tránh payload Livewire bị cắt
 * (`submit()` cắt còn 300). API **phân trang** (`?page=&per_page=`, mặc định 50,
 * tối đa 200) — trả đủ tổng trong `meta.total`.
 *
 * ## 20 tham số SP → query
 *
 * `ngay_ct1`→`pngay_ct1`, `ngay_ct2`→`pngay_ct2`, `ma_ct`→`pma_ct`, `tk`→`ptk`, `tk_du`→`ptk_du`, `ma_kh`→`pma_kh`, `ma_plkh1`→`pma_plkh1`, `ma_plkh2`→`pma_plkh2`, `ma_plkh3`→`pma_plkh3`, `so_ct1`→`pso_ct1`, `so_ct2`→`pso_ct2`, `ma_nt`→`pma_nt`, `ma_hd`→`pma_hd`, `ma_phi`→`pma_phi`, `dien_giai`→`pdien_giai`, `ma_bp`→`pma_bp`, `ma_spct`→`pma_spct`, `ma_lo`→`pma_lo`, `no_co`→`pNo_co`
 *
 * Nguồn dữ liệu: `AsGLRptF5TH01`.
 */
final class Glrptf5th01Query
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

        return AsGLRptF5TH01::call([
            'pma_cty' => $companyCode,
            'pngay_ct1' => (string) ($q['ngay_ct1'] ?? ''),
            'pngay_ct2' => (string) ($q['ngay_ct2'] ?? ''),
            'pma_ct' => (string) ($q['ma_ct'] ?? ''),
            'ptk' => (string) ($q['tk'] ?? ''),
            'ptk_du' => (string) ($q['tk_du'] ?? ''),
            'pma_kh' => (string) ($q['ma_kh'] ?? ''),
            'pma_plkh1' => (string) ($q['ma_plkh1'] ?? ''),
            'pma_plkh2' => (string) ($q['ma_plkh2'] ?? ''),
            'pma_plkh3' => (string) ($q['ma_plkh3'] ?? ''),
            'pso_ct1' => (string) ($q['so_ct1'] ?? ''),
            'pso_ct2' => (string) ($q['so_ct2'] ?? ''),
            'pma_nt' => (string) ($q['ma_nt'] ?? ''),
            'pma_hd' => (string) ($q['ma_hd'] ?? ''),
            'pma_phi' => (string) ($q['ma_phi'] ?? ''),
            'pdien_giai' => (string) ($q['dien_giai'] ?? ''),
            'pma_bp' => (string) ($q['ma_bp'] ?? ''),
            'pma_spct' => (string) ($q['ma_spct'] ?? ''),
            'pma_lo' => (string) ($q['ma_lo'] ?? ''),
            'pNo_co' => (string) ($q['no_co'] ?? ''),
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
     * Gia tri loc: null neu khong truyen/rong.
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
