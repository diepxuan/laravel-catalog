<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN01SL;
use Illuminate\Support\Collection;

/**
 * Đọc **SỔ CHI TIẾT CÔNG NỢ MỘT KHÁCH HÀNG — CÓ SỐ LƯỢNG** — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `So\Rpt\Arrptbccn01Sl` (+ alias `Arrptbccn01063038`) và
 * API `Api\V1\So\Rpt\Arrptbccn01SlController` (+ alias) đều gọi class này.
 *
 * ## 2 menu
 *
 * | Menu | Route | SP | rows |
 * |---|---|---|---:|
 * | `06.30.14` | `so.rpt.arrptbccn01063014` | `asARRptBCCN01` | (task 008) |
 * | `06.30.38` | `so.rpt.arrptbccn01063038` | `asARRptBCCN01SL` | (task 370) |
 *
 * ## 6 tham số SP
 *
 * | Query | SP param |
 * |---|---|
 * | `ngay1` | `Ngay1` |
 * | `ngay2` | `Ngay2` |
 * | `tk` | `Tk` |
 * | `ma_kh` | `ma_kh` |
 * | `ma_nt` | `ma_nt` |
 * | `ma_cty` | `ma_cty` |
 *
 * Web bắt buộc `Ngay1`, `Ngay2`, `Tk`, `ma_kh` (required) — API giữ đúng
 * (trả 422 khi thiếu).
 *
 * Nguồn dữ liệu: `asARRptBCCN01SL`.
 */
final class Arrptbccn01SlQuery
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

        return AsARRptBCCN01SL::call([
            'ma_cty' => $companyCode,
            'Ngay1'  => isset($q['ngay1']) && '' !== trim((string) $q['ngay1']) ? trim((string) $q['ngay1']) : now()->startOfMonth()->toDateString(),
            'Ngay2'  => isset($q['ngay2']) && '' !== trim((string) $q['ngay2']) ? trim((string) $q['ngay2']) : now()->toDateString(),
            'Tk'     => trim((string) ($q['tk'] ?? '')),
            'ma_kh'  => trim((string) ($q['ma_kh'] ?? '')),
            'ma_nt'  => trim((string) ($q['ma_nt'] ?? '')),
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
}
