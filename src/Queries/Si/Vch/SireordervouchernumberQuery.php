<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Si\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSiGetDmCt4ReOrderVN;
use Illuminate\Support\Collection;

/**
 * Đọc **SẮP XẾP LẠI SỐ CHỨNG TỪ** `SiReOrderVoucherNumber` — **READ-ONLY**,
 * menu `90.30.15`.
 *
 * TẦNG DÙNG CHUNG — web `Si\Vch\Sireordervouchernumber` và API
 * `Api\V1\Si\Vch\SireordervouchernumberController` đều gọi `asSiGetDmCt4ReOrderVN`.
 *
 * ## 4 tham số SP
 *
 * | Query | SP param |
 * |---|---|
 * | `ngay1` | `pNgay1` |
 * | `ngay2` | `pNgay2` |
 * | `language` | `pLanguage` (mặc định `vi-VN`) |
 * | `ma_cty` | `pMa_cty` |
 *
 * ## Dữ liệu thật
 *
 * `asSiGetDmCt4ReOrderVN` → **31 dòng** (cty 001).
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * `asSiReOrderVoucherNumber` (đánh lại số chứng từ) — chưa duyệt, KHÔNG gọi
 * từ màn hình này.
 *
 * Nguồn dữ liệu: `asSiGetDmCt4ReOrderVN`.
 */
final class SireordervouchernumberQuery
{
    use ResolvesCompany;

    /**
     * Danh sách chứng từ cho sắp xếp lại số.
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

        return AsSiGetDmCt4ReOrderVN::call([
            'pMa_cty'    => $companyCode,
            'pNgay1'     => isset($q['ngay1']) && '' !== trim((string) $q['ngay1']) ? trim((string) $q['ngay1']) : now()->startOfMonth()->toDateString(),
            'pNgay2'     => isset($q['ngay2']) && '' !== trim((string) $q['ngay2']) ? trim((string) $q['ngay2']) : now()->toDateString(),
            'pLanguage'  => trim((string) ($q['language'] ?? 'vi-VN')),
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
