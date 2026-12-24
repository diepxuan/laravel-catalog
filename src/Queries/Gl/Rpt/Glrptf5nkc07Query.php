<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsF5GLRptNKC07;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO `Glrptf5nkc07` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Rpt\Glrptf5nkc07` (extends `AbstractReport`) và API
 * `Api\V1\Gl\Rpt\Glrptf5nkc07Controller` đều gọi class này.
 *
 * ## ⚠️ Tên tham số SP KHÔNG có tiền tố `p`
 *
 * `Ngay_ct1` / `Ngay_ct2` (không phải `pNgay_ct1`/`pNgay_ct2`) — giữ đúng
 * chữ hoa/thường theo wrapper `AsF5GLRptNKC07`.
 *
 * ## 5 tham số SP → query
 *
 * `tk`→`pTk`, `ngay_ct1`→`Ngay_ct1`, `ngay_ct2`→`Ngay_ct2`, `ma_nt`→`pMa_nt`
 *
 * Nguồn dữ liệu: `AsF5GLRptNKC07`.
 */
final class Glrptf5nkc07Query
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

        return AsF5GLRptNKC07::call([
            'pMa_Cty' => $companyCode,
            'pTk' => (string) ($q['tk'] ?? ''),
            'Ngay_ct1' => (string) ($q['ngay_ct1'] ?? ''),
            'Ngay_ct2' => (string) ($q['ngay_ct2'] ?? ''),
            'pMa_nt' => (string) ($q['ma_nt'] ?? ''),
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
