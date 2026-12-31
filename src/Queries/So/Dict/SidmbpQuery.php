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
use Diepxuan\Simba\StoredProcedures\AsSIDelDMBP;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMBP;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMBP;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMBP;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục BỘ PHẬN `SiDmBp` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `So\Dict\Sidmbp` (base) + alias `Po\Dict\Sidmbp`,
 * `Gl\Dict\Sidmbp` và API `Api\V1\{So,Po,Gl}\Dict\SidmbpController` đều gọi
 * class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component CHỈ hiển thị bảng — view `so/dict/sidmbp.blade.php` không có
 * nút thêm/sửa/xoá. API đối xứng 1-1 nên cũng chỉ đọc.
 *
 * ## 1 bảng — 3 menu — 3 route
 *
 * | Route | menu |
 * |---|---|
 * | `so.dict.sidmbp` | `06.90.35` |
 * | `po.dict.sidmbp` | `10.90.11` |
 * | `gl.dict.sidmbp` | `90.10.23` |
 *
 * Dữ liệu thật: **7 dòng cty 001**, **4 dòng cty 002**.
 *
 * Nguồn dữ liệu: `asSIGetDMBP` (pMa_cty, pMa_bp, pStruct).
 */
class SidmbpQuery
{
    use ResolvesCompany;

    /**
     * Danh sách bộ phận.
     *
     * @param null|string $search Prefix theo `ma_bp` (SP làm prefix)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMBP::call([
            'pMa_cty'  => $companyCode,
            // Web truyen `$this->pMa_bp` (mac dinh '') -> chuoi rong khi khong search.
            'pMa_bp'   => trim((string) ($search ?? '')),
            'pStruct'  => '0',
        ]);
    }

    /**
     * Một bộ phận theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maBp, ?string $maCty = null): ?object
    {
        $target = trim($maBp);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maBp, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_bp')) === $target) {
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
     * Tạo bộ phận (asSIInsDMBP) — task 536.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_bp:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_bp'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_bp`.');
        }

        return $this->persist(AsSIInsDMBP::class, $ma, $data, $maCty, $user);
    }

    /**
     * Cập nhật bộ phận (asSIUpdDMBP) — task 536.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_bp:string,ret:int}
     */
    public function update(string $maBp, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maBp));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_bp`.');
        }

        return $this->persist(AsSIUpdDMBP::class, $ma, $data, $maCty, $user);
    }

    /**
     * Xoá bộ phận (asSIDelDMBP) — task 536.
     */
    public function delete(string $maBp, ?string $maCty = null): bool
    {
        $ma = strtoupper(trim($maBp));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsSIDelDMBP::call(['pMa_cty' => $companyCode, 'pMa_bp' => $ma]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá bộ phận '{$ma}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_bp:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'  => $companyCode,
            'pMa_bp'   => $ma,
            'pTen_bp'  => trim((string) ($data['ten_bp'] ?? '')),
            'pKsd'     => (bool) ($data['ksd'] ?? true),
            'pLUser'   => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_bp' => $ma, 'ret' => (int) $ret];
    }
}
