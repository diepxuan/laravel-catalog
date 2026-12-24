<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Co\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsCOGetDMPB12;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục PHÂN BỔ CHI PHÍ TỰ ĐỘNG `CoDmPb` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Co\Vch\Copb` và API `Api\V1\Co\Vch\CopbController` đều
 * gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web **chỉ hiển thị** kết quả đọc từ SP read-only (`asCOGetDMPB12`). SP ghi
 * `asCOCalcPb` (CÓ INSERT/UPDATE) **chưa gắn nút** trên web — task doc 468 ghi
 * rõ: "cần Sếp duyệt riêng". API đối xứng 1-1 nên cũng chỉ đọc.
 *
 * ## Dữ liệu thật
 *
 * | cty | Số dòng | module |
 * |---|---:|---|
 * | 001 | **0** | CO |
 * | 002 | **2** | CO |
 *
 * `CoDmPb` = 2 dòng (cty 002); `CoDmPbCachTinhHS` = 8 dòng (cả 2 cty).
 *
 * Bảng `CoDmPb` — khoá chính `ma_cty` + `id`.
 *
 * Nguồn dữ liệu: `asCOGetDMPB12` (pMa_cty, pNam, pModuleId).
 */
final class CopbQuery
{
    use ResolvesCompany;

    /** Module mặc định — đồng bộ web `Co\Vch\Copb::$pModuleId = 'CO'`. */
    public const DEFAULT_MODULE = 'CO';

    /**
     * Danh sách phân bổ chi phí.
     *
     * @param null|int    $nam       năm (mặc định năm hiện tại — đồng bộ web)
     * @param null|string $moduleId  module (mặc định `CO`)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?int $nam = null, ?string $moduleId = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $module = strtoupper(trim((string) ($moduleId ?? '')));
        if ('' === $module) {
            $module = self::DEFAULT_MODULE;
        }

        return AsCOGetDMPB12::call([
            'pMa_cty'    => $companyCode,
            'pNam'       => $nam ?? (int) now()->year,
            'pModuleId'  => $module,
        ]);
    }

    /**
     * Một dòng theo `id` — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findById(string $id, ?int $nam = null, ?string $moduleId = null, ?string $maCty = null): ?object
    {
        $target = trim($id);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($nam, $moduleId, $maCty) as $row) {
            if (trim((string) $this->value($row, 'id')) === $target) {
                return $row;
            }
        }

        return null;
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
