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
use Diepxuan\Simba\StoredProcedures\AsCARptTMNH02;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO TIỀN MẶT (mẫu 02) — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Ca\Rpt\Carpttmnh02` và API
 * `Api\V1\Ca\Rpt\Carpttmnh02Controller` đều gọi class này.
 *
 * ## 5 tham số SP
 *
 * | Query | SP param |
 * |---|---|
 * | `tk` | `pTk` |
 * | `ngay1` | `pNgay1` |
 * | `ngay2` | `pNgay2` |
 * | `ma_nt` | `pMaNt` |
 * | `ma_cty` | `pMa_Cty` |
 *
 * Nguồn dữ liệu: `asCARptTMNH02`.
 */
final class Carpttmnh02Query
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

        return AsCARptTMNH02::call([
            'pMa_Cty' => $companyCode,
            // Task 617: mac dinh TK 112 (tien gui ngan hang) cho "So tien gui ngan hang";
        // 331 la cong no phai tra, 111 la tien mat. Web Carpttmnh02 pTk='112'.
        'pTk'     => trim((string) ($q['tk'] ?? '112')) !== '' ? trim((string) ($q['tk'] ?? '112')) : '112',
            'pNgay1'  => (string) ($q['ngay1'] ?? now()->startOfMonth()->toDateString()),
            'pNgay2'  => (string) ($q['ngay2'] ?? now()->toDateString()),
            'pMaNt'   => trim((string) ($q['ma_nt'] ?? 'VND')),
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
