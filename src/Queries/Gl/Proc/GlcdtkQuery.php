<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Gl\Proc;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLGetCdTk;
use Illuminate\Support\Collection;

/**
 * Đọc SỐ DƯ ĐẦU KỲ CÁC TÀI KHOẢN `GlCdTk` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Proc\Glcdtk` và API
 * `Api\V1\Gl\Proc\GlcdtkController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * View `gl/proc/glcdtk.blade.php` chỉ có bảng + ô lọc năm (`wire:model`),
 * không nút thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * Đây là **khai báo tham số đầu kỳ tài khoản** — không phải bút toán.
 *
 * ## Dữ liệu thật
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **98** (năm 2016) |
 * | 002 | **96** |
 *
 * Nguồn dữ liệu: `asGLGetCdTk` (pMa_cty, pNam).
 */
final class GlcdtkQuery
{
    use ResolvesCompany;

    /**
     * Danh sách số dư đầu kỳ.
     *
     * @param null|int    $nam   năm (mặc định năm hiện tại — đồng bộ web mount())
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?int $nam = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsGLGetCdTk::call([
            'pMa_cty' => $companyCode,
            'pNam'    => $nam ?? (int) now()->year,
        ]);
    }

    /**
     * Một dòng theo `tk` — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $tk, ?int $nam = null, ?string $maCty = null): ?object
    {
        $target = trim($tk);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($nam, $maCty) as $row) {
            if (trim((string) $this->value($row, 'tk')) === $target) {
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
