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
use Diepxuan\Simba\StoredProcedures\AsSIDelDMNT;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMNT;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMNT;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMNT;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục NGOẠI TỆ `SiDmNt` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Ca\Dict\Sidmnt` và API
 * `Api\V1\Ca\Dict\SidmntController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component chỉ hiển thị bảng (không có nút thêm/sửa/xoá). API đối xứng
 * 1-1 nên chỉ đọc.
 *
 * Dữ liệu thật: **7 dòng cty 001**, **5 dòng cty 002**.
 *
 * Nguồn dữ liệu: `asSIGetDMNT` (pMa_cty, pMa_nt, pStruct).
 */
class SidmntQuery
{
    use ResolvesCompany;

    /**
     * Danh sách ngoại tệ.
     *
     * @param null|string $search Prefix theo `ma_nt`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMNT::call([
            'pMa_cty' => $companyCode,
            'pMa_nt'  => trim((string) ($search ?? '')),
            'pStruct' => '0',
        ]);
    }

    /**
     * Một ngoại tệ theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maNt, ?string $maCty = null): ?object
    {
        $target = trim($maNt);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maNt, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_nt')) === $target) {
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
     * Tạo ngoại tệ (asSIInsDMNT) — task 537.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nt:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_nt'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_nt`.');
        }

        return $this->persist(AsSIInsDMNT::class, $ma, $data, $maCty, $user);
    }

    /**
     * Cập nhật ngoại tệ (asSIUpdDMNT) — task 537.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nt:string,ret:int}
     */
    public function update(string $maNt, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maNt));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_nt`.');
        }

        return $this->persist(AsSIUpdDMNT::class, $ma, $data, $maCty, $user);
    }

    /**
     * Xoá ngoại tệ (asSIDelDMNT) — task 537.
     */
    public function delete(string $maNt, ?string $maCty = null): bool
    {
        $ma = strtoupper(trim($maNt));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsSIDelDMNT::call(['pMa_cty' => $companyCode, 'pMa_nt' => $ma]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá ngoại tệ '{$ma}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nt:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty' => $companyCode,
            'pMa_nt'  => $ma,
            'pTen_nt' => trim((string) ($data['ten_nt'] ?? '')),
            'pKsd'    => (bool) ($data['ksd'] ?? true),
            'pLUser'  => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_nt' => $ma, 'ret' => (int) $ret];
    }
}
