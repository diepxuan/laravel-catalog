<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Gl\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLGetDMKC;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục BÚT TOÁN KẾT CHUYỂN TỰ ĐỘNG `GlDmKc` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Dict\Gldmkc` (và alias `Co\Dict\Gldmkc`) với API
 * `Api\V1\{Gl,Co}\Dict\GldmkcController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component CHỈ hiển thị bảng (không có nút thêm/sửa/xoá — kiểm chứng:
 * view `gl/dict/gldmkc.blade.php` không có "Thêm"/"Sửa"/"Xoá"). API đối xứng
 * 1-1 với web nên cũng chỉ đọc.
 *
 * SP `asGLInsDMKC`/`asGLUpdDMKC`/`asGLDelDMKC` **có** tồn tại — nhưng bảng có
 * **khoá chính 6 cột** (`ma_cty`, `moduleid`, `tk`, `tk_du`, `id`, `stt`), rất
 * khó định danh qua URL và chưa có nghiệp vụ ghi trên Portal. Nếu sau này cần
 * ghi, làm task riêng (cần thiết kế URL + đồng bộ web trước).
 *
 * ## `pModuleid` quyết định dữ liệu
 *
 * | pModuleid | cty 001 | cty 002 |
 * |---|---:|---:|
 * | `GL` (mặc định) | 13 | 15 |
 * | `CO` | 0 | 1 |
 *
 * Nguồn dữ liệu: `asGLGetDMKC` (pMa_cty, pModuleid, pStruct).
 */
final class GldmkcQuery
{
    use ResolvesCompany;

    /** Module mặc định — đồng bộ web `Gl\Dict\Gldmkc::$pModuleid`. */
    public const DEFAULT_MODULE = 'GL';

    /** Module hợp lệ — 2 menu dùng chung bảng: GL và CO. */
    public const MODULES = ['GL', 'CO'];

    /**
     * Danh sách bút toán kết chuyển.
     *
     * @param null|string $moduleid `GL` (mặc định) | `CO`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $moduleid = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $moduleid = strtoupper(trim((string) ($moduleid ?? '')));
        if (!\in_array($moduleid, self::MODULES, true)) {
            $moduleid = self::DEFAULT_MODULE;
        }

        // `pStruct = '0'` — đồng bộ web (web truyền '0', khác với Gldmtk/Gldmnhvt
        // nơi '1' làm SP trả rỗng; ở đây web truyền '0' và trả đúng dữ liệu).
        return AsGLGetDMKC::call([
            'pMa_cty'   => $companyCode,
            'pModuleid' => $moduleid,
            'pStruct'   => '0',
        ]);
    }

    /**
     * Một dòng theo `moduleid` + `stt` — đủ định danh duy nhất cho UI.
     *
     * Khoá chính thật của bảng là 6 cột, nhưng trong phạm vi một `moduleid` thì
     * `stt` + `tk` + `tk_du` + `id` là duy nhất. Dùng `id` (INT) là gọn nhất.
     *
     * @return null|object
     */
    public function findById(string $id, ?string $moduleid = null, ?string $maCty = null): ?object
    {
        $target = trim($id);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($moduleid, $maCty) as $row) {
            if ((string) $this->value($row, 'id') === $target) {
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
