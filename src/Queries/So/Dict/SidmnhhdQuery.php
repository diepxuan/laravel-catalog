<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSIDelDMNHHD;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMNHHD;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMNHHD;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMNHHD;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **NHÓM HỢP ĐỒNG** `SiDmNhHd` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `So\Dict\Sidmnhhd` (+ alias Po/In) và API
 * `Api\V1\So\Dict\SidmnhhdController` (+ alias Po/In) đều gọi class này.
 *
 * ## 1 bảng — 3 menu — 3 route
 *
 * `So` (06.90.31), `Po` (10.90.07), `IN` (14.90.25) dùng chung bảng `SiDmNhHd`.
 *
 * ## 4 dòng (cty 002)
 *
 * `B001`, `B002`, `M001`, `M002` (task 084 verify).
 *
 * ## SP `asSIGetDMNHHD` (3 tham số)
 *
 * | Param | Ý nghĩa |
 * |---|---|
 * | `pMa_cty` | mã công ty |
 * | `pMa_nhhd` | mã nhóm (prefix search) |
 * | `pStruct` | `'0'` |
 *
 * Nguồn dữ liệu: `asSIGetDMNHHD`.
 */
class SidmnhhdQuery
{
    use ResolvesCompany;

    /**
     * Danh sách nhóm hợp đồng.
     *
     * @param null|string $search prefix theo `ma_nhhd` (SP làm prefix)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMNHHD::call([
            'pMa_cty'  => $companyCode,
            // Web truyen `$this->pMa_nhhd` (mac dinh '') -> chuoi rong khi khong search.
            'pMa_nhhd' => trim((string) ($search ?? '')),
            'pStruct'  => '0',
        ]);
    }

    /**
     * Một nhóm hợp đồng theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maNhhd, ?string $maCty = null): ?object
    {
        $target = trim($maNhhd);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maNhhd, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_nhhd')) === $target) {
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
     * Tạo nhóm hợp đồng (asSIInsDMNHHD) — task 540.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nhhd:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_nhhd'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_nhhd`.');
        }

        return $this->persist(AsSIInsDMNHHD::class, $ma, $data, $maCty, $user);
    }

    /**
     * Cập nhật nhóm hợp đồng (asSIUpdDMNHHD) — task 540.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nhhd:string,ret:int}
     */
    public function update(string $maNhhd, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maNhhd));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_nhhd`.');
        }

        return $this->persist(AsSIUpdDMNHHD::class, $ma, $data, $maCty, $user);
    }

    /**
     * Xoá nhóm hợp đồng (asSIDelDMNHHD) — task 540.
     */
    public function delete(string $maNhhd, ?string $maCty = null): bool
    {
        $ma = strtoupper(trim($maNhhd));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsSIDelDMNHHD::call(['pMa_cty' => $companyCode, 'pMa_nhhd' => $ma]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá nhóm hợp đồng '{$ma}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nhhd:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'   => $companyCode,
            'pMa_nhhd'  => $ma,
            'pTen_nhhd' => trim((string) ($data['ten_nhhd'] ?? '')),
            'pKsd'      => (bool) ($data['ksd'] ?? true),
            'pLUser'    => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_nhhd' => $ma, 'ret' => (int) $ret];
    }
}
