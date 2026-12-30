<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Co\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsCODelDMNHSPCT;
use Diepxuan\Simba\StoredProcedures\AsCOGetDMNHSPCT;
use Diepxuan\Simba\StoredProcedures\AsCOInsDMNHSPCT;
use Diepxuan\Simba\StoredProcedures\AsCOUpdDMNHSPCT;
use Illuminate\Support\Collection;

/**
 * Danh mục NHÓM CÔNG TRÌNH `CoDmNhspct` — CRUD (task 560).
 *
 * Web `Co\Dict\Codmnhspct`; SP `asCOGet/Ins/Upd/DelDMNHSPCT`.
 * Lưu ý key Ins/Upd của wrapper là chữ thường (`pma_nhspct`, `pten_nhspct`).
 */
final class CodmnhspctQuery
{
    use ResolvesCompany;

    /**
     * @param array<string, mixed> $q
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsCOGetDMNHSPCT::call([
            'pMa_cty'    => $companyCode,
            'pma_nhspct' => trim((string) ($q['search'] ?? $q['ma_nhspct'] ?? '')),
            'pStruct'    => '0',
        ]);
    }

    public function findByCode(string $ma, ?string $maCty = null): ?object
    {
        $target = strtoupper(trim($ma));
        if ('' === $target) {
            return null;
        }

        foreach ($this->list(['search' => $ma], $maCty) as $row) {
            $code = is_array($row) ? ($row['ma_nhspct'] ?? '') : ($row->ma_nhspct ?? '');
            if (strtoupper(trim((string) $code)) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        return null === $first ? [] : array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nhspct:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_nhspct'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_nhspct`.');
        }

        return $this->persist(AsCOInsDMNHSPCT::class, $ma, $data, $maCty, $user);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_nhspct:string,ret:int}
     */
    public function update(string $ma, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($ma));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_nhspct`.');
        }

        return $this->persist(AsCOUpdDMNHSPCT::class, $ma, $data, $maCty, $user);
    }

    public function delete(string $ma, ?string $maCty = null): bool
    {
        $ma = strtoupper(trim($ma));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsCODelDMNHSPCT::call(['pMa_cty' => $companyCode, 'pMa_nhspct' => $ma]);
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
     * @return array{ok:bool,ma_nhspct:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'      => $companyCode,
            'pma_nhspct'   => $ma,
            'pten_nhspct'  => trim((string) ($data['ten_nhspct'] ?? '')),
            'pCap'         => (int) ($data['cap'] ?? 0),
            'pStt_nhom'    => trim((string) ($data['stt_nhom'] ?? '')),
            'pNhom_me'     => trim((string) ($data['nhom_me'] ?? '')),
            'pGhi_chu'     => trim((string) ($data['ghi_chu'] ?? '')),
            'pCong_sl'     => (bool) ($data['cong_sl'] ?? false),
            'pKsd'         => (bool) ($data['ksd'] ?? true),
            'pLUser'       => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_nhspct' => $ma, 'ret' => (int) $ret];
    }
}
