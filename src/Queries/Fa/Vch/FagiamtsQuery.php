<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFADelGiamTS;
use Diepxuan\Simba\StoredProcedures\AsFAGetGiamTS;
use Diepxuan\Simba\StoredProcedures\AsFAUpdGiamTS;
use Illuminate\Support\Collection;

/**
 * Giảm TSCĐ `FaGiamTs` — CRUD (task 562).
 *
 * Web `Fa\Vch\Fagiamts`; SP `asFAGetGiamTS` / `asFAUpdGiamTS` / `asFADelGiamTS`.
 * DLL KHÔNG có Ins: cả Mới lẫn Sửa đều gọi `asFAUpdGiamTS` (upd cả FadmTs + FadmTs1).
 * Khoá: `ma_ts`.
 */
final class FagiamtsQuery
{
    use ResolvesCompany;

    /**
     * @return Collection<int, object>
     */
    public function list(?string $maTs = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsFAGetGiamTS::call([
            'pMa_cty' => $companyCode,
            'pMa_ts'  => trim((string) $maTs),
        ]);
    }

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        return null === $first ? [] : array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    public function find(string $maTs, ?string $maCty = null): ?object
    {
        $target = strtoupper(trim($maTs));
        if ('' === $target) {
            return null;
        }

        foreach ($this->list(null, $maCty) as $row) {
            $code = is_array($row) ? ($row['ma_ts'] ?? '') : ($row->ma_ts ?? '');
            if (strtoupper(trim((string) $code)) === $target) {
                return \is_array($row) ? (object) $row : $row;
            }
        }

        return null;
    }

    /**
     * Lưu giảm TS — dùng cho cả Mới lẫn Sửa (chỉ có asFAUpdGiamTS).
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_ts:string,ret:int}
     */
    public function save(array $data, ?string $maCty = null, string $user = ''): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maTs = trim((string) ($data['ma_ts'] ?? ''));
        if ('' === $maTs) {
            throw new \InvalidArgumentException('Thiếu `ma_ts`.');
        }

        $ret = $this->retOf(AsFAUpdGiamTS::call([
            'pMa_cty'       => $companyCode,
            'pMa_ts'        => $maTs,
            'pMa_Giam_Ts'   => trim((string) ($data['ma_giam_ts'] ?? '')),
            'pNgay_Giam'    => trim((string) ($data['ngay_giam'] ?? '')),
            'pSo_Luong'     => (float) ($data['so_luong'] ?? 0),
            'pSo_ct_giam'   => trim((string) ($data['so_ct_giam'] ?? '')),
            'pNgay_ct_giam' => trim((string) ($data['ngay_ct_giam'] ?? '')),
            'pUser'         => $user,
        ]));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể lưu giảm TS '{$maTs}' (pRet={$ret}).");
        }

        return ['ok' => true, 'ma_ts' => $maTs, 'ret' => 0];
    }

    public function delete(string $maTs, ?string $maCty = null, string $user = ''): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $ret = $this->retOf(AsFADelGiamTS::call([
            'pMa_cty' => $companyCode,
            'pMa_ts'  => trim($maTs),
            'pUser'   => $user,
        ]));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá giảm TS '{$maTs}' (pRet={$ret}).");
        }

        return true;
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
