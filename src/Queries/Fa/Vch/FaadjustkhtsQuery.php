<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFAGetKHTS;
use Diepxuan\Simba\StoredProcedures\AsFAUpdKHTS;
use Illuminate\Support\Collection;

/**
 * Điều chỉnh khấu hao TSCĐ `FaAdjustKhTs` — màn hình CHỈ Sửa (task 566).
 *
 * Web `Fa\Vch\Faadjustkhts`; SP `asFAGetKhTs` (đọc) + `asFAUpdKhTs` (ghi).
 * Không có SP Ins/Del → API chỉ có index/show/update.
 */
final class FaadjustkhtsQuery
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

        $nam = trim((string) ($q['nam'] ?? ''));
        $thang = trim((string) ($q['thang'] ?? ''));

        return AsFAGetKHTS::call([
            'pMa_cty' => $companyCode,
            'pNam'    => '' !== $nam ? (int) $nam : null,
            'pThang'  => '' !== $thang ? (int) $thang : null,
            'pMa_ts'  => trim((string) ($q['ma_ts'] ?? '')),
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

    public function find(string $maTs, ?int $nam = null, ?int $thang = null, ?string $maCty = null): ?object
    {
        $target = strtoupper(trim($maTs));
        if ('' === $target) {
            return null;
        }

        foreach ($this->list(['nam' => $nam, 'thang' => $thang], $maCty) as $row) {
            $code = is_array($row) ? ($row['ma_ts'] ?? '') : ($row->ma_ts ?? '');
            if (strtoupper(trim((string) $code)) === $target) {
                return \is_array($row) ? (object) $row : $row;
            }
        }

        return null;
    }

    /**
     * Cập nhật khấu hao (asFAUpdKhTs) — task 566.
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
        $nam = (int) ($data['nam'] ?? 0);
        $thang = (int) ($data['thang'] ?? 0);
        if ($nam <= 0 || $thang < 1 || $thang > 12) {
            throw new \InvalidArgumentException('`nam`/`thang` không hợp lệ.');
        }

        $res = AsFAUpdKHTS::call([
            'pMa_cty'    => $companyCode,
            'pNam'       => $nam,
            'pThang'     => $thang,
            'pMa_ts'     => $maTs,
            'pMa_ts_tgng' => trim((string) ($data['ma_ts_tgng'] ?? '')),
            'pKh_n1'     => (float) ($data['kh_n1'] ?? 0),
            'pKh_n2'     => (float) ($data['kh_n2'] ?? 0),
            'pKh_n3'     => (float) ($data['kh_n3'] ?? 0),
            'pKh_n4'     => (float) ($data['kh_n4'] ?? 0),
            'pMa_spct'   => trim((string) ($data['ma_spct'] ?? '')),
            'pMa_phi'    => trim((string) ($data['ma_phi'] ?? '')),
            'pma_bpsd'   => trim((string) ($data['ma_bpsd'] ?? '')),
            'ptk_kh'     => trim((string) ($data['tk_kh'] ?? '')),
            'ptk_cp'     => trim((string) ($data['tk_cp'] ?? '')),
            'pSua_kh'    => (bool) ($data['sua_kh'] ?? false),
        ]);

        $first = \is_object($res) && method_exists($res, 'first') ? $res->first() : $res;
        $ret = \is_array($first) ? (int) ($first['pRet'] ?? 0) : (int) ($first->pRet ?? 0);
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể điều chỉnh khấu hao '{$maTs}' (pRet={$ret}).");
        }

        return ['ok' => true, 'ma_ts' => $maTs, 'ret' => 0];
    }
}
