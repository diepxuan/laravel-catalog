<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSORptBCPT03;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Sorptbcpt03062020` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `So\Rpt\Sorptbcpt03062020` (extends `AbstractReport`) và API
 * `Api\V1\So\Rpt\Sorptbcpt03062020Controller` đều gọi class này.
 *
 * ## Tham số SP → query
 *
 * `ngay1`→`pNgay1`, `ngay2`→`pNgay2`, `ma_kh`→`pMa_kh`, `ma_nhkh`→`pMa_nhkh`, `ma_vt`→`pMa_vt`, `ma_nhvt`→`pMa_nhvt`, `ma_kho`→`pMa_kho`, `ma_bp`→`pMa_bp`, `ma_nvkd`→`pMa_nvkd`, `ma_hd`→`pMa_hd`, `ma_nhhd`→`pMa_nhhd`, `ma_plkh1`→`pMa_plkh1`, `ma_plkh2`→`pMa_plkh2`, `ma_plkh3`→`pMa_plkh3`, `ma_plvt1`→`pMa_plvt1`, `ma_plvt2`→`pMa_plvt2`, `ma_plvt3`→`pMa_plvt3`, `khuyen_mai`→`pkhuyen_mai`, `tra_ck`→`pTra_ck`, `hang_ban`→`pHang_ban`, `tra_lai`→`pTra_lai`, `ma_nt`→`pMa_nt`, `tkcp_bh`→`pTkCP_BH`
 *
 * Nguồn dữ liệu: `AsSORptBCPT03`.
 */
final class Sorptbcpt03062020Query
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

        return AsSORptBCPT03::call([
            'pMa_cty' => $companyCode,
            'pNgay1' => $this->val($q, 'ngay1'),
            'pNgay2' => $this->val($q, 'ngay2'),
            'pMa_kh' => $this->val($q, 'ma_kh'),
            'pMa_nhkh' => $this->val($q, 'ma_nhkh'),
            'pMa_vt' => $this->val($q, 'ma_vt'),
            'pMa_nhvt' => $this->val($q, 'ma_nhvt'),
            'pMa_kho' => $this->val($q, 'ma_kho'),
            'pMa_bp' => $this->val($q, 'ma_bp'),
            'pMa_nvkd' => $this->val($q, 'ma_nvkd'),
            'pMa_hd' => $this->val($q, 'ma_hd'),
            'pMa_nhhd' => $this->val($q, 'ma_nhhd'),
            'pMa_plkh1' => $this->val($q, 'ma_plkh1'),
            'pMa_plkh2' => $this->val($q, 'ma_plkh2'),
            'pMa_plkh3' => $this->val($q, 'ma_plkh3'),
            'pMa_plvt1' => $this->val($q, 'ma_plvt1'),
            'pMa_plvt2' => $this->val($q, 'ma_plvt2'),
            'pMa_plvt3' => $this->val($q, 'ma_plvt3'),
            'pkhuyen_mai' => $this->val($q, 'khuyen_mai'),
            'pTra_ck' => $this->val($q, 'tra_ck'),
            'pHang_ban' => $this->val($q, 'hang_ban'),
            'pTra_lai' => $this->val($q, 'tra_lai'),
            'pMa_nt' => $this->val($q, 'ma_nt'),
            'pTkCP_BH' => $this->val($q, 'tkcp_bh'),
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