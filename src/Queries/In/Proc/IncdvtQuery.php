<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\In\Proc;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINGetCDVT;
use Illuminate\Support\Collection;

/**
 * Đọc **NHẬP SỐ TỒN ĐẦU KỲ** `InCdVt` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `In\Proc\Incdvt` (menu `14.10.32`) và API
 * `Api\V1\In\Proc\IncdvtController` đều đọc cùng SP `asINGetCDVT`.
 *
 * ## 6 tham số SP
 *
 * | Param | Ý nghĩa |
 * |---|---|
 * | `pMa_cty` | mã công ty |
 * | `pNam` | năm tài chính (mặc định năm hiện tại) |
 * | `pMa_vt` | mã vật tư |
 * | `pMa_kho` | mã kho |
 * | `pMa_vitri` | mã vị trí |
 * | `pTk_vt` | tài khoản vật tư |
 *
 * ## Dữ liệu thật
 *
 * `asINGetCDVT` trả **15.015 dòng** (cty 001, năm 2026) → bắt buộc phân trang
 * `?page=&per_page=` (mặc định 50, tối đa 200).
 *
 * Nguồn dữ liệu: `asINGetCDVT`.
 */
final class IncdvtQuery
{
    use ResolvesCompany;

    /**
     * Danh sách số tồn đầu kỳ.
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

        return AsINGetCDVT::call([
            'pMa_cty'  => $companyCode,
            'pNam'     => isset($q['nam']) && is_numeric($q['nam']) ? (int) $q['nam'] : (int) now()->year,
            'pMa_vt'   => (string) ($q['ma_vt'] ?? ''),
            'pMa_kho'  => (string) ($q['ma_kho'] ?? ''),
            'pMa_vitri' => (string) ($q['ma_vitri'] ?? ''),
            'pTk_vt'   => (string) ($q['tk_vt'] ?? ''),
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
