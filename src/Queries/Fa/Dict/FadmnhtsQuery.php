<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFADelDMNHTS;
use Diepxuan\Simba\StoredProcedures\AsFAGetDMNHTS;
use Diepxuan\Simba\StoredProcedures\AsFAInsDMNHTS;
use Diepxuan\Simba\StoredProcedures\AsFAUpdDMNHTS;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **NHÓM TÀI SẢN** `FaDmNhts` — **READ-ONLY**, menu `20.90.11`.
 *
 * TẦNG DÙNG CHUNG — web `Fa\Dict\Fadmnhts` và API `Api\V1\Fa\Dict\FadmnhtsController`
 * đều gọi `asFAGetDMNHTS`.
 *
 * ## Dữ liệu thật
 *
 * `asFAGetDMNHTS` (pMa_cty, pMa_nhts, pStruct='0', pLoai_nh) →
 * **7 dòng (cty 002)** / 0 dòng (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`) + lọc `pLoai_nh`.
 *
 * Nguồn dữ liệu: `asFAGetDMNHTS`.
 */
final class FadmnhtsQuery
{
    use ResolvesCompany;

    /**
     * Danh sách nhóm tài sản.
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

        return AsFAGetDMNHTS::call([
            'pMa_cty'  => $companyCode,
            'pMa_nhts' => trim((string) ($q['search'] ?? '')),
            'pStruct'  => '0',
            'pLoai_nh' => trim((string) ($q['loai_nh'] ?? '')),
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
     * Tạo nhóm tài sản (asFAInsDMNHTS) — task 576.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nhts:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_nhts'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_nhts`.');
        }

        return $this->persist(AsFAInsDMNHTS::class, $ma, $data, $maCty, $user);
    }

    /**
     * Cập nhật (asFAUpdDMNHTS) — task 576.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nhts:string,ret:int}
     */
    public function update(string $maNhts, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maNhts));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_nhts`.');
        }

        return $this->persist(AsFAUpdDMNHTS::class, $ma, $data, $maCty, $user);
    }

    /**
     * Xoá nhóm tài sản (asFADelDMNHTS) — task 576. Cần `loai_nh` theo SP.
     */
    public function delete(string $maNhts, string $loaiNh = '', ?string $maCty = null): bool
    {
        $ma = strtoupper(trim($maNhts));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsFADelDMNHTS::call([
            'pMa_cty'  => $companyCode,
            'pMa_nhts' => $ma,
            'pLoai_nh' => $loaiNh,
        ]);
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
     * @return array{ok:bool,ma_nhts:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'   => $companyCode,
            'pMa_nhts'  => $ma,
            'pLoai_nh'  => trim((string) ($data['loai_nh'] ?? '')),
            'pTen_nhts' => trim((string) ($data['ten_nhts'] ?? '')),
            'pKsd'      => (bool) ($data['ksd'] ?? true),
            'pLUser'    => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_nhts' => $ma, 'ret' => (int) $ret];
    }
}
