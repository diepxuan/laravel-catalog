<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFAGetDMNV;
use Diepxuan\Simba\StoredProcedures\AsFAUpdDMNV;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục **NGUỒN VỐN** `FaDmNv` — **READ-ONLY**, menu `20.90.02`.
 *
 * TẦNG DÙNG CHUNG — web `Fa\Dict\Fadmnv` và API `Api\V1\Fa\Dict\FadmnvController`
 * đều gọi `asFAGetDMNV`.
 *
 * ## Dữ liệu thật
 *
 * `asFAGetDMNV` (pMa_cty, pMa_nv, pStruct='0') → **4 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 *
 * Nguồn dữ liệu: `asFAGetDMNV`.
 */
final class FadmnvQuery
{
    use ResolvesCompany;

    /**
     * Danh sách nguồn vốn.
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

        return AsFAGetDMNV::call([
            'pMa_cty' => $companyCode,
            'pMa_nv'  => trim((string) ($q['search'] ?? '')),
            'pStruct' => '0',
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
     * Cập nhật nguồn vốn (asFAUpdDMNV) — task 575.
     *
     * Web `Fa\Dict\Fadmnv` là **edit-only** (chỉ nút Sửa; không Mới/Xoá).
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nv:string,ret:int}
     */
    public function update(string $maNv, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maNv));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_nv`.');
        }

        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsFAUpdDMNV::call([
            'pMa_cty' => $companyCode,
            'pMa_nv'  => $ma,
            'pTen_nv' => trim((string) ($data['ten_nv'] ?? '')),
            'pKsd'    => (bool) ($data['ksd'] ?? true),
            'pLUser'  => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_nv' => $ma, 'ret' => (int) $ret];
    }
}
