<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Ca\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSIInsdmngh;
use Diepxuan\Simba\StoredProcedures\AsSIUpddmngh;
use Diepxuan\Simba\StoredProcedures\AssiDeldmngh;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMNGH;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục NGÂN HÀNG `SiDmNgh` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Ca\Dict\Sidmngh` và API
 * `Api\V1\Ca\Dict\SidmnghController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component chỉ hiển thị bảng (không có nút thêm/sửa/xoá). API đối xứng
 * 1-1 nên chỉ đọc.
 *
 * Dữ liệu thật: **47 dòng cty 001 & 002**.
 *
 * Nguồn dữ liệu: `asSIGetDMNGH` (pMa_cty, pMa_ngh, pStruct).
 */
class SidmnghQuery
{
    use ResolvesCompany;

    /**
     * Danh sách ngân hàng.
     *
     * @param null|string $search Prefix theo `ma_ngh`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMNGH::call([
            'pMa_cty' => $companyCode,
            'pMa_ngh' => trim((string) ($search ?? '')),
            'pStruct' => '0',
        ]);
    }

    /**
     * Một ngân hàng theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maNgh, ?string $maCty = null): ?object
    {
        $target = trim($maNgh);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maNgh, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_ngh')) === $target) {
                return $row;
            }
        }

        return null;
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }

    /**
     * Tạo ngân hàng (asSIInsdmngh) — task 539.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_ngh:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_ngh'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_ngh`.');
        }

        return $this->persist(AsSIInsdmngh::class, $ma, $data, $maCty, $user);
    }

    /**
     * Cập nhật ngân hàng (asSIUpddmngh) — task 539.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_ngh:string,ret:int}
     */
    public function update(string $maNgh, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maNgh));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_ngh`.');
        }

        return $this->persist(AsSIUpddmngh::class, $ma, $data, $maCty, $user);
    }

    /**
     * Xoá ngân hàng (AssiDeldmngh) — task 539.
     */
    public function delete(string $maNgh, ?string $maCty = null): bool
    {
        $ma = strtoupper(trim($maNgh));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AssiDeldmngh::call(['pMa_cty' => $companyCode, 'pMa_ngh' => $ma]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá ngân hàng '{$ma}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_ngh:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'   => $companyCode,
            'pMa_ngh'   => $ma,
            'pTen_ngh'  => trim((string) ($data['ten_ngh'] ?? '')),
            'pGhi_chu'  => trim((string) ($data['ghi_chu'] ?? '')),
            'pKsd'      => (bool) ($data['ksd'] ?? true),
            'pLUser'    => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_ngh' => $ma, 'ret' => (int) $ret];
    }
}
