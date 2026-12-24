<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Ca\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsCARptTMNH01;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO TIỀN MẶT — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Ca\Rpt\Carpttmnh01` và API
 * `Api\V1\Ca\Rpt\Carpttmnh01Controller` đều gọi class này.
 *
 * ## 5 tham số SP
 *
 * | Query | SP param |
 * |---|---|
 * | `tk` | `pTk` |
 * | `ngay_ct1` | `pNgay_Ct1` |
 * | `ngay_ct2` | `pNgay_ct2` |
 * | `ma_nt` | `pMa_Nt` |
 * | `ma_cty` | `pMa_Cty` |
 *
 * Nguồn dữ liệu: `asCARptTMNH01` (qua `GlCt::getCARptTMNH01`).
 */
final class Carpttmnh01Query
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

        return AsCARptTMNH01::call([
            'pMa_Cty'   => $companyCode,
            'pTk'       => trim((string) ($q['tk'] ?? '')),
            'pNgay_Ct1' => (string) ($q['ngay_ct1'] ?? now()->startOfMonth()->toDateString()),
            'pNgay_ct2' => (string) ($q['ngay_ct2'] ?? now()->toDateString()),
            'pMa_Nt'    => trim((string) ($q['ma_nt'] ?? 'VND')),
        ]);
    }

    /**
     * Tên cột của dòng đầu.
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
}
