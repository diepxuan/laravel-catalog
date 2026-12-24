<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Co\Proc;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGetCOdd;
use Illuminate\Support\Collection;

/**
 * Đọc **ĐỊNH MỨC CHI TIẾT** `CoDD1` — **READ-ONLY**, đối xứng web
 * `Co\Proc\Codd1181011` (extends `Co\Proc\Codd1`).
 *
 * ## 5 tham số SP `asGetCOdd`
 *
 * | Query | SP param |
 * |---|---|
 * | `nam` | `pNam` |
 * | `thang` | `pThang` |
 * | `ma_spct` | `pMa_spct` |
 * | `tk` | `pTk` |
 * | `ma_cty` | `pMa_cty` |
 *
 * Web có ô lọc năm/tháng/mã SPCT/tài khoản (`wire:model.live`), không có nút
 * thêm/sửa/xoá → API chỉ đọc.
 *
 * Nguồn dữ liệu: `asGetCOdd`.
 */
final class Codd1181011Query
{
    use ResolvesCompany;

    /**
     * Danh sách định mức chi tiết.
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

        return AsGetCOdd::call([
            'pMa_cty'  => $companyCode,
            'pNam'     => isset($q['nam']) && is_numeric($q['nam']) ? (int) $q['nam'] : (int) now()->year,
            'pThang'   => isset($q['thang']) && is_numeric($q['thang']) ? (int) $q['thang'] : (int) now()->month,
            'pMa_spct' => trim((string) ($q['ma_spct'] ?? '')),
            'pTk'      => trim((string) ($q['tk'] ?? '')),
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
