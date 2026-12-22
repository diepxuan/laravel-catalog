<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Co\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsCOGetDMSPCT;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục SẢN PHẨM / CÔNG TRÌNH `CoDmSpct` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Co\Dict\Codmspct` (+ 2 alias `Codmspct189002/189005`)
 * và API `Api\V1\Co\Dict\CodmspctController` (+ 2 alias) đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component CHỈ hiển thị bảng — view `co/dict/codmspct.blade.php` không có
 * nút thêm/sửa/xoá (kiểm chứng `grep -c 'Thêm|Sửa|Xoá'` → 0). API đối xứng
 * 1-1 nên cũng chỉ đọc.
 *
 * (SP `asCOIns/Upd/DelDMSPCT` có tồn tại nhưng wrapper **hỏng** — `AsCOInsDMSPCT`
 * truyền mảng rỗng, `AsCODelDMSPCT` thiếu `pRet`. Chưa có nghiệp vụ ghi trên
 * Portal → nếu cần ghi, làm task riêng kèm sửa wrapper.)
 *
 * ## `pIsSP` quyết định dữ liệu — 2 menu dùng chung bảng
 *
 * | `pIsSP` | Ý nghĩa | cty 001 | cty 002 |
 * |---|---|---:|---:|
 * | `'1'` | Sản phẩm | **19** | 5 |
 * | `'0'` | Công trình | **0** | 0 |
 * | `''` | (rỗng) | 0 | 0 |
 *
 * `pStruct` phải = `'0'` (khác `'0'` → WHERE sai → 0 dòng).
 *
 * Nguồn dữ liệu: `asCOGetDMSPCT` (pMa_cty, pMa_spct, pStruct, pIsSP).
 */
final class CodmspctQuery
{
    use ResolvesCompany;

    /** Sản phẩm — menu 18.90.02 (`pIsSP='1'`). */
    public const SAN_PHAM = '1';

    /** Công trình — menu 18.90.05 (`pIsSP='0'`). */
    public const CONG_TRINH = '0';

    /** Giá trị `pStruct` bắt buộc — khác '0' thì SP trả rỗng. */
    private const P_STRUCT = '0';

    /**
     * Danh sách sản phẩm / công trình.
     *
     * @param null|string $isSp `'1'` sản phẩm (mặc định) | `'0'` công trình
     * @param null|string $search Prefix theo `ma_spct` (SP dùng `=`, không LIKE)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $isSp = null, ?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $isSp = trim((string) ($isSp ?? self::SAN_PHAM));
        if (!\in_array($isSp, [self::SAN_PHAM, self::CONG_TRINH], true)) {
            $isSp = self::SAN_PHAM;
        }

        // SP loc `a.san_pham = @pIsSP` (dau `=`, KHONG phai LIKE) —
        // `pMa_spct` la dieu kien `=`, truyen rong de lay het.
        return AsCOGetDMSPCT::call([
            'pMa_cty'  => $companyCode,
            'pMa_spct' => trim((string) $search),
            'pStruct'  => self::P_STRUCT,
            'pIsSP'    => $isSp,
        ]);
    }

    /**
     * Một sản phẩm/công trình theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maSpct, ?string $isSp = null, ?string $maCty = null): ?object
    {
        $target = trim($maSpct);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($isSp, $maSpct, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_spct')) === $target) {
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
