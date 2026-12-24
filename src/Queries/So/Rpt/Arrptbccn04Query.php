<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN04;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Arrptbccn04` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `So\Rpt\Arrptbccn04` (extends `AbstractReport`) và API
 * `Api\V1\So\Rpt\Arrptbccn04Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay1`→`Ngay1`, `ngay2`→`Ngay2`, `tk`→`Tk`, `group`→`pGroup`, `detail`→`pDetail`, `ma_hd`→`ma_hd`, `ma_kh`→`ma_kh`, `ma_plkh1`→`ma_plkh1`, `ma_plkh2`→`ma_plkh2`, `ma_plkh3`→`ma_plkh3`, `ma_bp`→`pMa_BP`, `ma_nvkd`→`pMa_NVKD`, `ma_spct`→`pMa_SPCT`, `ma_nt`→`ma_nt`
 *
 * Nguồn dữ liệu: `AsARRptBCCN04`.
 */
final class Arrptbccn04Query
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

        return AsARRptBCCN04::call([
            'pMa_cty' => $companyCode,
            'Ngay1' => $this->val($q, 'ngay1'),
            'Ngay2' => $this->val($q, 'ngay2'),
            'Tk' => $this->val($q, 'tk'),
            'pGroup' => $this->val($q, 'group'),
            'pDetail' => $this->val($q, 'detail'),
            'ma_hd' => $this->val($q, 'ma_hd'),
            'ma_kh' => $this->val($q, 'ma_kh'),
            'ma_plkh1' => $this->val($q, 'ma_plkh1'),
            'ma_plkh2' => $this->val($q, 'ma_plkh2'),
            'ma_plkh3' => $this->val($q, 'ma_plkh3'),
            'pMa_BP' => $this->val($q, 'ma_bp'),
            'pMa_NVKD' => $this->val($q, 'ma_nvkd'),
            'pMa_SPCT' => $this->val($q, 'ma_spct'),
            'ma_nt' => $this->val($q, 'ma_nt'),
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