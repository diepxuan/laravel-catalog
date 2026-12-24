<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Fa\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFaGetDMTS;
use Illuminate\Support\Collection;

/**
 * Đọc SỔ TÀI SẢN CỐ ĐỊNH `FaDmTs` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Fa\Vch\Fadmts` và API
 * `Api\V1\Fa\Vch\FadmtsController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component chỉ hiển thị bảng + filter `pMa_ts` (không có nút thêm/sửa/xoá —
 * view chỉ có `wire:model` cho ô lọc, `grep -c` không có nút). API đối xứng 1-1
 * nên chỉ đọc.
 *
 * ## Dữ liệu thật
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **0** |
 * | 002 | **1** (TS001 — mặt bằng showroom) |
 *
 * Bảng `FaDmTs` — khoá chính `ma_cty` + `ma_ts`.
 *
 * Nguồn dữ liệu: `asFaGetDMTS` (pMa_cty, pMa_ts, pStruct).
 */
final class FadmtsQuery
{
    use ResolvesCompany;

    /**
     * Danh sách tài sản cố định.
     *
     * @param null|string $search Prefix theo `ma_ts` (SP dùng `=`)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsFaGetDMTS::call([
            'pMa_cty' => $companyCode,
            'pMa_ts'  => trim((string) ($search ?? '')),
            'pStruct' => '0',
        ]);
    }

    /**
     * Một tài sản theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maTs, ?string $maCty = null): ?object
    {
        $target = trim($maTs);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maTs, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_ts')) === $target) {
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
