<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Si\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMCT;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục KHAI BÁO MÀN HÌNH NHẬP CHỨNG TỪ `SiDmCt` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Si\Vch\Sidmct` và API
 * `Api\V1\Si\Vch\SidmctController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component chỉ hiển thị bảng + 2 ô lọc (`pPhan_he`, `pMa_ct` —
 * `wire:model`), không có nút thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## Dữ liệu thật
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **31** |
 * | 002 | **31** |
 *
 * Bảng `SiDmCt` có 51 dòng; khoá chính `ma_cty` + `ma_ct`.
 *
 * Nguồn dữ liệu: `asSIGetDMCT` (pMa_cty, pMa_ct, pPhan_he, pLanguage, pStruct).
 */
final class SidmctQuery
{
    use ResolvesCompany;

    /** Ngôn ngữ mặc định — đồng bộ web `$this->pLanguage = 'vi-VN'`. */
    private const LANGUAGE = 'vi-VN';

    /**
     * Danh sách khai báo màn hình chứng từ.
     *
     * @param null|string $search Prefix theo `ma_ct`
     * @param null|string $phanHe Prefix theo `phan_he`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $phanHe = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMCT::call([
            'pMa_cty'   => $companyCode,
            'pMa_ct'    => trim((string) ($search ?? '')),
            'pPhan_he'  => trim((string) ($phanHe ?? '')),
            'pLanguage' => self::LANGUAGE,
            'pStruct'   => '0',
        ]);
    }

    /**
     * Một khai báo theo mã chứng từ — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maCt, ?string $phanHe = null, ?string $maCty = null): ?object
    {
        $target = trim($maCt);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maCt, $phanHe, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_ct')) === $target) {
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
