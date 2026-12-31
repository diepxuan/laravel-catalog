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
use Diepxuan\Simba\StoredProcedures\AsSIDelDMPHI;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMPHI;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMPHI;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMPHI;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục KHOẢN MỤC PHÍ `SiDmPhi` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Dict\Sidmphi` (+ 2 alias `Sidmphi179004`,
 * `Sidmphi901020`) và API `Api\V1\Gl\Dict\SidmphiController` (+ 2 alias) đều
 * gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component CHỈ hiển thị bảng — view `gl/dict/sidmphi.blade.php` không có
 * nút thêm/sửa/xoá (`grep -c 'Thêm|Sửa|Xoá'` → 0). API đối xứng 1-1 nên cũng
 * chỉ đọc.
 *
 * ## 2 menu dùng chung bảng
 *
 * | Menu | Route |
 * |---|---|
 * | `17.90.04` | `gl.dict.sidmphi179004` |
 * | `90.10.20` | `gl.dict.sidmphi901020` |
 *
 * Dữ liệu thật: **7 dòng cty 001**, **4 dòng cty 002**.
 *
 * Nguồn dữ liệu: `asSIGetDMPHI` (pMa_cty, pMa_phi, pStruct).
 */
class SidmphiQuery
{
    use ResolvesCompany;

    /**
     * Danh sách khoản mục phí.
     *
     * @param null|string $search Prefix theo `ma_phi` (SP làm prefix)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMPHI::call([
            'pMa_cty'  => $companyCode,
            // Web truyen `$this->pMa_phi` (mac dinh '') -> chuoi rong khi khong search.
            'pMa_phi'  => trim((string) ($search ?? '')),
            'pStruct'  => '0',
        ]);
    }

    /**
     * Một khoản mục phí theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maPhi, ?string $maCty = null): ?object
    {
        $target = trim($maPhi);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maPhi, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_phi')) === $target) {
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
     * Tạo khoản mục phí (asSIInsDMPHI) — task 541.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_phi:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_phi'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_phi`.');
        }

        return $this->persist(AsSIInsDMPHI::class, $ma, $data, $maCty, $user);
    }

    /**
     * Cập nhật khoản mục phí (asSIUpdDMPHI) — task 541.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_phi:string,ret:int}
     */
    public function update(string $maPhi, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maPhi));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_phi`.');
        }

        return $this->persist(AsSIUpdDMPHI::class, $ma, $data, $maCty, $user);
    }

    /**
     * Xoá khoản mục phí (asSIDelDMPHI) — task 541.
     */
    public function delete(string $maPhi, ?string $maCty = null): bool
    {
        $ma = strtoupper(trim($maPhi));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsSIDelDMPHI::call(['pMa_cty' => $companyCode, 'pMa_phi' => $ma]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá khoản mục phí '{$ma}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_phi:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'  => $companyCode,
            'pMa_phi'  => $ma,
            'pTen_phi' => trim((string) ($data['ten_phi'] ?? '')),
            'pKsd'     => (bool) ($data['ksd'] ?? true),
            'pLUser'   => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_phi' => $ma, 'ret' => (int) $ret];
    }
}
