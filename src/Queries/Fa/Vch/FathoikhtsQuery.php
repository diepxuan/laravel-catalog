<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFaDelDungKH;
use Diepxuan\Simba\StoredProcedures\AsFaGetDungKH;
use Diepxuan\Simba\StoredProcedures\AsFaInsDungKH;
use Diepxuan\Simba\StoredProcedures\AsFaUpdDungKH;
use Illuminate\Support\Collection;

/**
 * Tạm ngừng khấu hao TSCĐ `FaThoiKHTS` (DungKH) — CRUD (task 564).
 *
 * Web `Fa\Vch\Fathoikhts`; SP `asFaGet/Ins/Upd/DelDungKH`.
 * Khoá composite: `ma_ts` + `ngay_dung_kh`.
 */
final class FathoikhtsQuery
{
    use ResolvesCompany;

    /**
     * @return Collection<int, object>
     */
    public function list(?string $maTs = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsFaGetDungKH::call(['pMa_cty' => $companyCode]);
    }

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        return null === $first ? [] : array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    public function find(string $key, ?string $maCty = null): ?object
    {
        $parts = explode('::', $key);
        if (2 !== \count($parts)) {
            return null;
        }

        return $this->findByKey($parts[0], $parts[1], $maCty);
    }

    public function findByKey(string $maTs, string $ngayDungKh, ?string $maCty = null): ?object
    {
        $ma = strtoupper(trim($maTs));
        $d = substr(trim($ngayDungKh), 0, 10);

        foreach ($this->list(null, $maCty) as $row) {
            $a = \is_array($row) ? $row : (array) $row;
            if (strtoupper(trim((string) ($a['ma_ts'] ?? ''))) === $ma
                && substr((string) ($a['ngay_dung_kh'] ?? ''), 0, 10) === $d) {
                return \is_array($row) ? (object) $row : $row;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,key:string,ret:int}
     */
    public function insert(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsFaInsDungKH::class, $data, $maCty, $user, false);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,key:string,ret:int}
     */
    public function save(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsFaUpdDungKH::class, $data, $maCty, $user, true);
    }

    public function delete(string $maTs, string $ngayDungKh, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $ret = $this->retOf(AsFaDelDungKH::call([
            'pMa_cty'       => $companyCode,
            'pMa_Ts'        => trim($maTs),
            'pNgay_dung_kh' => trim($ngayDungKh),
        ]));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá tạm ngừng KH '{$maTs}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,key:string,ret:int}
     */
    private function persist(string $spClass, array $data, ?string $maCty, string $user, bool $isEdit): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maTs = trim((string) ($data['ma_ts'] ?? ''));
        $ngayDungKh = trim((string) ($data['ngay_dung_kh'] ?? ''));
        if ('' === $maTs || '' === $ngayDungKh) {
            throw new \InvalidArgumentException('Thiếu `ma_ts` / `ngay_dung_kh`.');
        }

        $payload = [
            'pMa_cty'       => $companyCode,
            'pMa_ts'        => $maTs,
            'pNgay_dung_kh' => $ngayDungKh,
            'pNgay_kh_lai'  => trim((string) ($data['ngay_kh_lai'] ?? '')),
            'pDien_giai'    => trim((string) ($data['dien_giai'] ?? '')),
            'pCUser'        => $user,
        ];
        if ($isEdit) {
            $payload['pLUser'] = $user;
        }

        $ret = $this->retOf($spClass::call($payload));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Lỗi lưu tạm ngừng KH '{$maTs}' (pRet={$ret}).");
        }

        return ['ok' => true, 'key' => "{$maTs}::{$ngayDungKh}", 'ret' => 0];
    }

    private function retOf(mixed $res): int
    {
        $first = \is_object($res) && method_exists($res, 'first') ? $res->first() : $res;
        if (\is_array($first)) {
            return (int) ($first['pRet'] ?? $first['PRet'] ?? 0);
        }

        return (int) (is_object($first) ? ($first->pRet ?? 0) : 0);
    }
}
