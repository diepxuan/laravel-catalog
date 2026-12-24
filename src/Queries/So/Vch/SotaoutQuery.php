<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGetTAOUT;
use Illuminate\Support\Collection;

/**
 * Đọc **HOÁ ĐƠN ĐẦU RA** `SOTaOut` — **READ-ONLY**, menu `06.10.03`.
 *
 * TẦNG DÙNG CHUNG — web `So\Vch\Sotaout` và API `Api\V1\So\Vch\SotaoutController`
 * đều gọi SP `asGetTAOUT`.
 *
 * ## 4 tham số SP
 *
 * | Query | SP param |
 * |---|---|
 * | (cố định) | `pStt_rec` = `''` |
 * | (cố định) | `pStt_rec0` = `''` |
 * | (cố định) | `pStruct` = `'0'` |
 * | `ma_cty` | `pMa_cty` |
 *
 * Web gọi `asGetTAOUT pMa_cty, pStt_rec='', pStt_rec0='', pStruct='0'` →
 * **84.932 dòng** (cty 001). Web lọc client + cắt **500 dòng** đầu.
 *
 * ## ⚠️ BẮT BUỘC PHÂN TRANG — 84.932 dòng
 *
 * API phân trang `?page=&per_page=` (mặc định 50, tối đa 200), `search` lọc
 * client theo so_ct / ma_kh / ten_kh (giống web), tổng trong `meta.total`.
 *
 * ## Chỉ đọc — web chỉ có bảng + ô tìm kiếm.
 *
 * Nguồn dữ liệu: `asGetTAOUT` (pMa_cty, pStt_rec, pStt_rec0, pStruct).
 */
final class SotaoutQuery
{
    use ResolvesCompany;

    /**
     * Danh sách hoá đơn đầu ra.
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

        $rows = AsGetTAOUT::call([
            'pMa_cty'   => $companyCode,
            'pStt_rec'  => '',
            'pStt_rec0' => '',
            'pStruct'   => '0',
        ]);

        if (isset($q['search']) && '' !== trim((string) $q['search'])) {
            $s = mb_strtolower(trim((string) $q['search']));
            $rows = $rows->filter(static fn ($it): bool => str_contains(mb_strtolower((string) ($it->so_ct ?? '')), $s)
                || str_contains(mb_strtolower((string) ($it->ma_kh ?? '')), $s)
                || str_contains(mb_strtolower((string) ($it->ten_kh ?? '')), $s))->values();
        }

        return $rows;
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
