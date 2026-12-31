<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFADelDTSD;
use Diepxuan\Simba\StoredProcedures\AsFAGetDTSD;
use Diepxuan\Simba\StoredProcedures\AsFAInsDTSD;
use Diepxuan\Simba\StoredProcedures\AsFAUpdDTSD;
use Illuminate\Support\Collection;

/**
 * Điều chuyển tài sản `FaChuyenTS` (DTSD) — CRUD (task 565).
 *
 * Web `Fa\Vch\Fachuyents201017` (route fa.vch.fachuyents201017);
 * SP `asFAGet/Ins/Upd/DelDTSD`.
 * Khoá composite: `ma_ts` + `ngay` + `loai_dt`.
 */
final class Fachuyents201017Query
{
    use ResolvesCompany;

    /**
     * @return Collection<int, object>
     */
    public function list(?string $maTs = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsFAGetDTSD::call(['pMa_cty' => $companyCode]);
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
     * Tìm theo khoá composite dạng `ma_ts::ngay::loai_dt` (phục vụ API {key}).
     */
    public function find(string $key, ?string $maCty = null): ?object
    {
        $parts = explode('::', $key);
        if (3 !== \count($parts)) {
            return null;
        }

        return $this->findByKey($parts[0], $parts[1], $parts[2], $maCty);
    }

    public function findByKey(string $maTs, string $ngay, string $loaiDt, ?string $maCty = null): ?object
    {
        $ma = strtoupper(trim($maTs));
        $d = substr(trim($ngay), 0, 10);
        $loai = trim($loaiDt);

        foreach ($this->list(null, $maCty) as $row) {
            $a = \is_array($row) ? $row : (array) $row;
            if (strtoupper(trim((string) ($a['ma_ts'] ?? ''))) === $ma
                && substr((string) ($a['ngay'] ?? ''), 0, 10) === $d
                && trim((string) ($a['loai_dt'] ?? '')) === $loai) {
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
        return $this->persist(AsFAInsDTSD::class, $data, $maCty, $user, false);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,key:string,ret:int}
     */
    public function save(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsFAUpdDTSD::class, $data, $maCty, $user, true);
    }

    public function delete(string $maTs, string $ngay, string $loaiDt, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $ret = $this->retOf(AsFADelDTSD::call([
            'pMa_cty'  => $companyCode,
            'pMa_ts'   => trim($maTs),
            'pNgay'    => trim($ngay),
            'pLoai_dt' => trim($loaiDt),
        ]));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá điều chuyển '{$maTs}' (pRet={$ret}).");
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
        $ngay = trim((string) ($data['ngay'] ?? ''));
        $loaiDt = trim((string) ($data['loai_dt'] ?? ''));
        if ('' === $maTs || '' === $ngay || '' === $loaiDt) {
            throw new \InvalidArgumentException('Thiếu `ma_ts` / `ngay` / `loai_dt`.');
        }

        $now = date('Y-m-d H:i:s');
        $payload = [
            'pMa_cty'  => $companyCode,
            'pMa_ts'   => $maTs,
            'pNgay'    => $ngay,
            'pLoai_dt' => $loaiDt,
            'pMa_bpsd' => trim((string) ($data['ma_bpsd'] ?? '')),
            'pMa_spct' => trim((string) ($data['ma_spct'] ?? '')),
            'pMa_phi'  => trim((string) ($data['ma_phi'] ?? '')),
            'pTk_ts'   => trim((string) ($data['tk_ts'] ?? '')),
            'pTk_kh'   => trim((string) ($data['tk_kh'] ?? '')),
            'pTk_cp'   => trim((string) ($data['tk_cp'] ?? '')),
            'pLdate'   => $now,
            'pLuser'   => $user,
        ];
        if (!$isEdit) {
            $payload['pCdate'] = $now;
            $payload['pCuser'] = $user;
        }

        $ret = $this->retOf($spClass::call($payload));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Lỗi lưu điều chuyển '{$maTs}' (pRet={$ret}).");
        }

        return ['ok' => true, 'key' => "{$maTs}::{$ngay}::{$loaiDt}", 'ret' => 0];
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
