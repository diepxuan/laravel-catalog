<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSIDelDMHTTT;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMHTTT;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMHTTT;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMHTTT;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **HÌNH THỨC THANH TOÁN** `SiDmHttt` — **READ-ONLY**, menu `06.90.05`.
 *
 * TẦNG DÙNG CHUNG — web `So\Dict\Sodmhttt` (+ alias `Po\Dict\Podmhttt`) và API
 * `Api\V1\So\Dict\SodmhtttController` (+ alias PO) đều gọi `asSIGetDMHTTT`.
 *
 * ## Dùng chung bảng — phân biệt `pModuleid`
 *
 * | Module | Menu | `pModuleid` | Số dòng |
 * |---|---|---|---:|
 * | SO | `06.90.05` | `'SO'` | **7** |
 * | PO | `10.90.02` | `'PO'` | **6** |
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 * SP ghi `asSIInsDMHTTT` / `asSIUpdDMHTTT` / `asSIDelDMHTTT` có tồn tại nhưng
 * chưa audit payload.
 *
 * Nguồn dữ liệu: `asSIGetDMHTTT` (pMa_cty, pMa_httt, pModuleid, pStruct='0').
 */
class SodmhtttQuery
{
    use ResolvesCompany;

    /**
     * Danh sách hình thức thanh toán.
     *
     * @param array<string, mixed> $q        Bộ lọc từ request
     * @param null|string          $maCty
     * @param null|string          $moduleId `'SO'` | `'PO'` | `'IN'`
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null, ?string $moduleId = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMHTTT::call([
            'pMa_cty'   => $companyCode,
            'pMa_httt'  => trim((string) ($q['search'] ?? '')),
            'pModuleid' => trim((string) ($moduleId ?? 'SO')),
            'pStruct'   => '0',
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
     * Tạo hình thức TT (asSIInsDMHTTT) — task 554.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_httt:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, ?string $moduleId = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_httt'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_httt`.');
        }

        return $this->persist(AsSIInsDMHTTT::class, $ma, $data, $maCty, $moduleId, $user);
    }

    /**
     * Cập nhật hình thức TT (asSIUpdDMHTTT) — task 554.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_httt:string,ret:int}
     */
    public function update(string $maHttt, array $data, ?string $maCty = null, ?string $moduleId = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maHttt));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_httt`.');
        }

        return $this->persist(AsSIUpdDMHTTT::class, $ma, $data, $maCty, $moduleId, $user);
    }

    /**
     * Xoá hình thức TT (asSIDelDMHTTT) — task 554.
     */
    public function delete(string $maHttt, ?string $maCty = null, ?string $moduleId = null): bool
    {
        $ma = strtoupper(trim($maHttt));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);
        $module = strtoupper(trim((string) ($moduleId ?? 'SO'))) ?: 'SO';

        $res = AsSIDelDMHTTT::call([
            'pMa_cty'    => $companyCode,
            'pMa_httt'   => $ma,
            'pModuleid'  => $module,
        ]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá HTTT '{$ma}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_httt:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, ?string $moduleId, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);
        $module = strtoupper(trim((string) ($moduleId ?? 'SO'))) ?: 'SO';

        $res = $spClass::call([
            'pMa_cty'             => $companyCode,
            'pMa_httt'            => $ma,
            'pModuleid'           => $module,
            'pTen_httt'           => trim((string) ($data['ten_httt'] ?? '')),
            'pTk'                 => trim((string) ($data['tk'] ?? '')),
            'pTk_thue_gtgt_mua'   => trim((string) ($data['tk_thue_gtgt_mua'] ?? '')),
            'pTk_thue_gtgt_ban'   => trim((string) ($data['tk_thue_gtgt_ban'] ?? '')),
            'pTk_thue_nk'         => trim((string) ($data['tk_thue_nk'] ?? '')),
            'pTk_thue_xk'         => trim((string) ($data['tk_thue_xk'] ?? '')),
            'pTk_gtgt_nk_no'      => trim((string) ($data['tk_gtgt_nk_no'] ?? '')),
            'pTk_gtgt_nk_co'      => trim((string) ($data['tk_gtgt_nk_co'] ?? '')),
            'pTk_thue_gtgt_xk'    => trim((string) ($data['tk_thue_gtgt_xk'] ?? '')),
            'pTK_thue_ttdb'       => trim((string) ($data['tk_thue_ttdb'] ?? '')),
            'pTk_ck'              => trim((string) ($data['tk_ck'] ?? '')),
            'pKsd'                => (bool) ($data['ksd'] ?? true),
            'pLUser'              => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_httt' => $ma, 'ret' => (int) $ret];
    }
}
