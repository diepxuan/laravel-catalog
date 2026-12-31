<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSODelDMTS;
use Diepxuan\Simba\StoredProcedures\AsSOGetDMTS;
use Diepxuan\Simba\StoredProcedures\AsSOInsDMTS;
use Diepxuan\Simba\StoredProcedures\AsSOUpdDMTS;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **THUẾ SUẤT** `SoDmTs` — **READ-ONLY**, menu `06.90.50`.
 *
 * TẦNG DÙNG CHUNG — web `So\Dict\Sodmts` và API `Api\V1\So\Dict\SodmtsController`
 * đều gọi `asSOGetDMTS`.
 *
 * ## Dữ liệu thật
 *
 * `asSOGetDMTS` (pMa_cty, pMa_thue, pStruct='0') → **5 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 * SP ghi `asSOInsDMTS` / `asSOUpdDMTS` / `asSODelDMTS` có tồn tại nhưng chưa audit.
 *
 * Nguồn dữ liệu: `asSOGetDMTS`.
 */
class SodmtsQuery
{
    use ResolvesCompany;

    /**
     * Danh sách thuế suất.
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

        return AsSOGetDMTS::call([
            'pMa_cty'  => $companyCode,
            'pMa_thue' => trim((string) ($q['search'] ?? '')),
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
     * Tạo thuế suất (asSOInsDMTS) — task 556.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_thue:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_thue'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_thue`.');
        }

        return $this->persist(AsSOInsDMTS::class, $ma, $data, $maCty, $user);
    }

    /**
     * Cập nhật thuế suất (asSOUpdDMTS) — task 556.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_thue:string,ret:int}
     */
    public function update(string $maThue, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maThue));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_thue`.');
        }

        return $this->persist(AsSOUpdDMTS::class, $ma, $data, $maCty, $user);
    }

    /**
     * Xoá thuế suất (asSODelDMTS) — task 556.
     */
    public function delete(string $maThue, ?string $maCty = null): bool
    {
        $ma = strtoupper(trim($maThue));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsSODelDMTS::call(['pMa_cty' => $companyCode, 'pMa_thue' => $ma]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá thuế suất '{$ma}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_thue:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'     => $companyCode,
            'pMa_thue'    => $ma,
            'pTen_Thue'   => trim((string) ($data['ten_thue'] ?? '')),
            'pTs_gtgt'    => (float) ($data['ts_gtgt'] ?? 0),
            'pKct'        => (bool) ($data['kct'] ?? false),
            'pTk_thue_co' => trim((string) ($data['tk_thue_co'] ?? '')),
            'pKsd'        => (bool) ($data['ksd'] ?? true),
            'pLUser'      => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_thue' => $ma, 'ret' => (int) $ret];
    }
}
