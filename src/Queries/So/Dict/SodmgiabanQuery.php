<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSODeldmgiaban;
use Diepxuan\Simba\StoredProcedures\AsSOGetdmgiaban;
use Diepxuan\Simba\StoredProcedures\AsSOInsDMgiaban;
use Diepxuan\Simba\StoredProcedures\AsSOUpddmgiaban;
use Illuminate\Support\Collection;

/**
 * Danh mục GIÁ BÁN `SoDmGiaBan` — CRUD (task 559).
 *
 * Khoá composite: `ma_vt` + `ngay_ad` + `ma_nt`.
 * Web `So\Dict\Sodmgiaban`; SP `asSOGet/Ins/Upd/DelDmGiaBan`.
 */
final class SodmgiabanQuery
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

        return AsSOGetdmgiaban::call(['pMa_cty' => $companyCode]);
    }

    /**
     * Tìm 1 dòng theo khoá composite (khớp chính xác cả 3).
     */
    public function findByKey(string $maVt, string $ngayAd, string $maNt, ?string $maCty = null): ?object
    {
        $vt = strtoupper(trim($maVt));
        $nt = strtoupper(trim($maNt));
        $ngay = trim($ngayAd);

        foreach ($this->list([], $maCty) as $row) {
            $rv = strtoupper(trim((string) (is_array($row) ? ($row['ma_vt'] ?? '') : ($row->ma_vt ?? ''))));
            $rt = strtoupper(trim((string) (is_array($row) ? ($row['ma_nt'] ?? '') : ($row->ma_nt ?? ''))));
            $rd = trim((string) (is_array($row) ? ($row['ngay_ad'] ?? '') : ($row->ngay_ad ?? '')));
            if ($rv === $vt && $rt === $nt && substr($rd, 0, 10) === substr($ngay, 0, 10)) {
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
     * @return array{ok:bool,key:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsSOInsDMgiaban::class, $data, $maCty, $user);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,key:string,ret:int}
     */
    public function update(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsSOUpddmgiaban::class, $data, $maCty, $user);
    }

    /**
     * Xoá 1 dòng giá bán theo `ma_vt` + `ngay_ad` + `ma_nt`.
     */
    public function delete(string $maVt, string $ngayAd, string $maNt, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsSODeldmgiaban::call([
            'pMa_cty'  => $companyCode,
            'pMa_vt'   => strtoupper(trim($maVt)),
            'pNgay_ad' => trim($ngayAd),
            'pMa_nt'   => strtoupper(trim($maNt)),
        ]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá giá bán (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,key:string,ret:int}
     */
    private function persist(string $spClass, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maVt = strtoupper(trim((string) ($data['ma_vt'] ?? '')));
        $ngayAd = trim((string) ($data['ngay_ad'] ?? ''));
        $maNt = strtoupper(trim((string) ($data['ma_nt'] ?? '')));
        if ('' === $maVt || '' === $ngayAd || '' === $maNt) {
            throw new \InvalidArgumentException('Thiếu `ma_vt` / `ngay_ad` / `ma_nt`.');
        }

        $res = $spClass::call([
            'pMa_cty'  => $companyCode,
            'pMa_vt'   => $maVt,
            'pNgay_ad' => $ngayAd,
            'pMa_nt'   => $maNt,
            'pGia_nt2' => (float) ($data['gia_nt2'] ?? 0),
            'pLUser'   => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'key' => "{$maVt}::{$ngayAd}::{$maNt}", 'ret' => (int) $ret];
    }
}
