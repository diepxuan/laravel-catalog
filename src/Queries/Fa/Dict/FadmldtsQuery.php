<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Fa\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFaGetDMLDTG;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục LÝ DO TĂNG GIẢM TÀI SẢN `FaDmLdtg` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Fa\Dict\Fadmldts` và API
 * `Api\V1\Fa\Dict\FadmldtsController` đều gọi class này.
 *
 * ## ⚠️ LỆCH TÊN: web `Fadmldts` ↔ SP/bảng `DMLDTG`
 *
 * | | |
 * |---|---|
 * | Web component (task 242) | `Fa\Dict\Fadmldts` (route `fa.dict.fadmldts`) |
 * | DLL / bảng / SP thật | **`FADMLDTG`** / `FaDmLdtg` / `asFaGetDMLDTG` |
 *
 * `simba-docs/data/sysDAOInfo.md`: `FADMLDTG | asFAGetDMLDTG | ...`.
 * Task doc 242 ghi bảng `DMLDTS` (sai) — simba-docs chỉ có `FaDmLdtg`.
 * Đặt tên Query/Controller theo tên **web/route** (`Fadmldts`) để đối xứng
 * 1-1; gọi SP **đúng tên** `asFaGetDMLDTG`.
 *
 * ## Vì sao chỉ đọc
 *
 * View `fa/dict/fadmldts.blade.php` chỉ có ô lọc `search`, không nút
 * thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## Dữ liệu thật
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **0** |
 * | 002 | **7** |
 *
 * Bảng `FaDmLdtg` — khoá chính `ma_cty` + `ma_ldtg`.
 * `tg` = `T` (tăng) / `G` (giảm); `ksd` default **1** (không sử dụng).
 *
 * Nguồn dữ liệu: `asFaGetDMLDTG` (pMa_cty, pMa_ldtg, pStruct).
 */
final class FadmldtsQuery
{
    use ResolvesCompany;

    /**
     * Danh sách lý do tăng giảm tài sản.
     *
     * @param null|string $search Prefix theo `ma_ldtg`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsFaGetDMLDTG::call([
            'pMa_cty'  => $companyCode,
            'pMa_ldtg' => trim((string) ($search ?? '')),
            'pStruct'  => '0',
        ]);
    }

    /**
     * Một lý do theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maLdtg, ?string $maCty = null): ?object
    {
        $target = trim($maLdtg);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maLdtg, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_ldtg')) === $target) {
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
