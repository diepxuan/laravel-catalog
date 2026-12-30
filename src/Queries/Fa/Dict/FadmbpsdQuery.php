<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFADelDMBPSD;
use Diepxuan\Simba\StoredProcedures\AsFAGetDMBPSD;
use Diepxuan\Simba\StoredProcedures\AsFAInsDMBPSD;
use Diepxuan\Simba\StoredProcedures\AsFAUpdDMBPSD;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **BỘ PHẬN SỬ DỤNG** `FaDmBpsd` — **READ-ONLY**, menu `20.90.08`.
 *
 * TẦNG DÙNG CHUNG — web `Fa\Dict\Fadmbpsd` và API `Api\V1\Fa\Dict\FadmbpsdController`
 * đều gọi `asFAGetDMBPSD`.
 *
 * ## Dữ liệu thật
 *
 * `asFAGetDMBPSD` (pMa_cty, pMa_bpsd, pStruct='0') → **3 dòng (cty 002)**.
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Nguồn dữ liệu: `asFAGetDMBPSD`.
 */
final class FadmbpsdQuery
{
    use ResolvesCompany;

    /**
     * Danh sách bộ phận sử dụng.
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

        return AsFAGetDMBPSD::call([
            'pMa_cty'  => $companyCode,
            'pMa_bpsd' => trim((string) ($q['search'] ?? '')),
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
     * Tạo bộ phận SD (asFAInsDMBPSD) — task 571.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_bpsd:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_bpsd'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_bpsd`.');
        }

        return $this->persist(AsFAInsDMBPSD::class, $ma, $data, $maCty, $user);
    }

    /**
     * Cập nhật (asFAUpdDMBPSD) — task 571.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_bpsd:string,ret:int}
     */
    public function update(string $maBpsd, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maBpsd));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_bpsd`.');
        }

        return $this->persist(AsFAUpdDMBPSD::class, $ma, $data, $maCty, $user);
    }

    /**
     * Xoá (asFADelDMBPSD) — task 571.
     */
    public function delete(string $maBpsd, ?string $maCty = null): bool
    {
        $ma = strtoupper(trim($maBpsd));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsFADelDMBPSD::call(['pMa_cty' => $companyCode, 'pMa_bpsd' => $ma]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá '{$ma}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_bpsd:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'  => $companyCode,
            'pMa_bpsd' => $ma,
            'pTen_bpsd' => trim((string) ($data['ten_bpsd'] ?? '')),
            'pKsd'     => (bool) ($data['ksd'] ?? true),
            'pLUser'   => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_bpsd' => $ma, 'ret' => (int) $ret];
    }
}
