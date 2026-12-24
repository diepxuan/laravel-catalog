<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN03;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Arrptbccn03` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `So\Rpt\Arrptbccn03` (extends `AbstractReport`) và API
 * `Api\V1\So\Rpt\Arrptbccn03Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay1`→`Ngay1`, `ngay2`→`Ngay2`, `tk`→`Tk`, `ma_kh`→`ma_kh`, `ma_plkh1`→`ma_plkh1`, `ma_plkh2`→`ma_plkh2`, `ma_plkh3`→`ma_plkh3`, `ma_nt`→`ma_nt`
 *
 * Nguồn dữ liệu: `AsARRptBCCN03`.
 */
final class Arrptbccn03Query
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

        return AsARRptBCCN03::call([
            'ma_cty' => $companyCode,
            'Ngay1' => $this->val($q, 'ngay1') ?? now()->startOfMonth()->toDateString(),
            'Ngay2' => $this->val($q, 'ngay2') ?? now()->toDateString(),
            'Tk' => '',
            'ma_kh' => '',
            'ma_plkh1' => '',
            'ma_plkh2' => '',
            'ma_plkh3' => '',
            'ma_nt' => $this->val($q, 'ma_nt') ?? 'VND',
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
