<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSODelDMNVKD;
use Diepxuan\Simba\StoredProcedures\AsSOGetDMNVKD;
use Diepxuan\Simba\StoredProcedures\AsSOInsDMNVKD;
use Diepxuan\Simba\StoredProcedures\AsSOUpdDMNVKD;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **NHÂN VIÊN KINH DOANH** `SoDmNvkd` — **READ-ONLY**, menu `06.90.38`.
 *
 * TẦNG DÙNG CHUNG — web `So\Dict\Sodmnvkd` và API
 * `Api\V1\So\Dict\SodmnvkdController` đều gọi `asSOGetDMNVKD`.
 *
 * ## Dữ liệu thật
 *
 * `asSOGetDMNVKD` (pMa_cty, pMa_nvkd, pStruct='0') → **11 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 * (SP ghi `asSOInsDMNVKD` / `asSOUpdDMNVKD` / `asSODelDMNVKD` có tồn tại nhưng
 * chưa audit payload — mở ở task riêng.)
 *
 * Nguồn dữ liệu: `asSOGetDMNVKD`.
 */
class SodmnvkdQuery
{
    use ResolvesCompany;

    /**
     * Danh sách nhân viên kinh doanh.
     *
     * @param array<string, mixed> $q     Bộ lọc từ request
     * @param null|string          $maCty
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSOGetDMNVKD::call([
            'pMa_cty'  => $companyCode,
            'pMa_nvkd' => trim((string) ($q['search'] ?? '')),
            'pStruct'  => '0',
        ]);
    }

    /**
     * Tên cột của dòng đầu.
     *
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        if (null === $first) {
            return [];
        }

        return array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    /**
     * Tạo nhân viên KD (asSOInsDMNVKD) — task 555.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nvkd:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_nvkd'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_nvkd`.');
        }

        return $this->persist(AsSOInsDMNVKD::class, $ma, $data, $maCty, $user);
    }

    /**
     * Cập nhật nhân viên KD (asSOUpdDMNVKD) — task 555.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nvkd:string,ret:int}
     */
    public function update(string $maNvkd, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maNvkd));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_nvkd`.');
        }

        return $this->persist(AsSOUpdDMNVKD::class, $ma, $data, $maCty, $user);
    }

    /**
     * Xoá nhân viên KD (asSODelDMNVKD) — task 555.
     */
    public function delete(string $maNvkd, ?string $maCty = null): bool
    {
        $ma = strtoupper(trim($maNvkd));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsSODelDMNVKD::call(['pMa_cty' => $companyCode, 'pMa_nvkd' => $ma]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá nhân viên KD '{$ma}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nvkd:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'   => $companyCode,
            'pMa_nvkd'  => $ma,
            'pTen_nvkd' => trim((string) ($data['ten_nvkd'] ?? '')),
            'pKsd'      => (bool) ($data['ksd'] ?? true),
            'pLUser'    => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_nvkd' => $ma, 'ret' => (int) $ret];
    }
}
