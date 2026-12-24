<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Gl\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLGetDMKC4KC;
use Illuminate\Support\Collection;

/**
 * Đọc **KẾT CHUYỂN TỰ ĐỘNG** `GLPost2GLKC` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Vch\Glpost2glkc` (+ alias `Co\Vch\Glpost2glkc`) và
 * API `Api\V1\Gl\Vch\Glpost2glkcController` (+ alias) đều gọi class này.
 *
 * ## 2 menu — cùng DLL, khác `moduleid`
 *
 * | Menu | Route | moduleid |
 * |---|---|---|
 * | `02.10.05` | `gl.vch.glpost2glkc` | `GL` |
 * | `18.10.02` | `co.vch.glpost2glkc` | `CO` |
 *
 * `asGLGetDMKC4KC` (pMa_cty, pModuleid, pStruct='0'):
 * cty 001 module GL = **13**, CO = 0; cty 002 GL = 15, CO = 1.
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * `asGLCrtKC` (tạo kết chuyển, INSERT=1/UPDATE=2) và `asGLDelKC` (xoá) tồn tại
 * nhưng **màn hình chưa gắn nút tạo/xoá** → API chỉ đọc. Mở ở task riêng.
 *
 * Nguồn dữ liệu: `asGLGetDMKC4KC`.
 */
final class Glpost2glkcQuery
{
    use ResolvesCompany;

    /** Moduleid mặc định — đồng bộ web `Gl\Vch\Glpost2glkc::MODULE_ID`. */
    public const MODULE_ID = 'GL';

    /**
     * Danh sách bút toán kết chuyển.
     *
     * @param null|string $moduleId `GL` hoặc `CO`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $moduleId = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsGLGetDMKC4KC::call([
            'pMa_cty'   => $companyCode,
            'pModuleid' => trim((string) ($moduleId ?? self::MODULE_ID)),
            'pStruct'   => '0',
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
