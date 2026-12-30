<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINDelDMLO;
use Diepxuan\Simba\StoredProcedures\AsINGetDMLO;
use Diepxuan\Simba\StoredProcedures\AsINInsDMLO;
use Diepxuan\Simba\StoredProcedures\AsINUpdDMLO;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **LÔ HÀNG** `InDmLo` — **READ-ONLY**, menu `14.90.20`.
 *
 * TẦNG DÙNG CHUNG — web `In\Dict\Indmlo` và API `Api\V1\In\Dict\IndmloController`
 * đều gọi `asINGetDMLO`.
 *
 * ## Dữ liệu thật
 *
 * `asINGetDMLO` (pMa_cty, pMa_lo, pStruct='0') → **4 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Nguồn dữ liệu: `asINGetDMLO`.
 */
final class IndmloQuery
{
    use ResolvesCompany;

    /**
     * Danh sách lô hàng.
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

        return AsINGetDMLO::call([
            'pMa_cty'  => $companyCode,
            'pMa_lo'   => trim((string) ($q['search'] ?? '')),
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
     * Tạo lô hàng (asINInsDMLO) — task 580.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_lo:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $maLo = strtoupper(trim((string) ($data['ma_lo'] ?? '')));
        if ('' === $maLo) {
            throw new \InvalidArgumentException('Thiếu `ma_lo` khi tạo lô hàng.');
        }

        return $this->persist(AsINInsDMLO::class, $maLo, $data, $maCty, $user);
    }

    /**
     * Cập nhật lô hàng (asINUpdDMLO) — task 580.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_lo:string,ret:int}
     */
    public function update(string $maLo, array $data, ?string $maCty = null, string $user = ''): array
    {
        $maLo = strtoupper(trim($maLo));
        if ('' === $maLo) {
            throw new \InvalidArgumentException('Thiếu `ma_lo` khi cập nhật lô hàng.');
        }

        return $this->persist(AsINUpdDMLO::class, $maLo, $data, $maCty, $user);
    }

    /**
     * Xoá lô hàng (asINDelDMLO) — task 580.
     */
    public function delete(string $maLo, ?string $maCty = null): bool
    {
        $maLo = strtoupper(trim($maLo));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsINDelDMLO::call([
            'pMa_cty' => $companyCode,
            'pMa_lo'  => $maLo,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá lô '{$maLo}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_lo:string,ret:int}
     */
    private function persist(string $spClass, string $maLo, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'     => $companyCode,
            'pMa_lo'      => $maLo,
            'pTen_lo'     => trim((string) ($data['ten_lo'] ?? '')),
            'pHan_dung'   => '' !== trim((string) ($data['han_dung'] ?? '')) ? $data['han_dung'] : null,
            'pTrang_thai' => trim((string) ($data['trang_thai'] ?? '')),
            'pKsd'        => (bool) ($data['ksd'] ?? true),
            'pLUser'      => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_lo' => $maLo, 'ret' => (int) $ret];
    }
}
