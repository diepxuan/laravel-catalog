<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFaDelDMTS1;
use Diepxuan\Simba\StoredProcedures\AsFaGetDMTS1;
use Diepxuan\Simba\StoredProcedures\AsFaInsDmTs1;
use Diepxuan\Simba\StoredProcedures\AsFaUpdDmTs1;
use Illuminate\Support\Collection;

/**
 * Thay đổi nguyên giá TSCĐ `FaDgts` (DMTS1) — CRUD (task 563).
 *
 * Web `Fa\Vch\Fadgts`; SP `asFaGet/Ins/Upd/DelDMTS1`.
 * Khoá composite: `ma_ts` + `ma_ts_tgng`.
 */
final class FadgtsQuery
{
    use ResolvesCompany;

    /** Map field API → param SP (đúng case sys.parameters, lấy từ web). */
    private const SP_MAP = [
        'ma_ts' => 'pMa_ts', 'ma_ts_tgng' => 'pMa_ts_tgng', 'dien_giai' => 'pDien_giai',
        'tang_giam' => 'pTang_giam', 'ma_ldtg' => 'pMa_ldtg', 'so_ct' => 'pSo_ct',
        'ngay_ct' => 'pNgay_ct', 'ngay_tg' => 'pNgay_tg', 'ngay_gt_cl' => 'pNgay_gt_cl',
        'ngay_bdkh' => 'pNgay_bdkh', 'ngay_tkh' => 'pNgay_tkh', 'ngay_giam' => 'pNgay_giam',
        'tinh_kh' => 'pTinh_kh', 'st_kh' => 'pSt_kh', 'tl_kh' => 'pTl_kh',
        'so_luong' => 'pSo_luong', 'sua_kh' => 'pSua_kh', 'is_giam' => 'pIs_giam',
        'is_tkh' => 'pIs_tkh', 'ksd' => 'pKsd',
        'ng_gia_n1' => 'pNg_gia_n1', 'ng_gia_n2' => 'pNg_gia_n2',
        'ng_gia_n3' => 'pNg_gia_n3', 'ng_gia_n4' => 'pNg_gia_n4', 't_ng_gia' => 'pT_ng_gia',
        'gt_kh_n1' => 'pGt_kh_n1', 'gt_kh_n2' => 'pGt_kh_n2', 'gt_kh_n3' => 'pGt_kh_n3',
        'gt_kh_n4' => 'pGt_kh_n4', 't_gt_kh' => 'pT_gt_kh',
        'gt_cl_n1' => 'pGt_cl_n1', 'gt_cl_n2' => 'pGt_cl_n2', 'gt_cl_n3' => 'pGt_cl_n3',
        'gt_cl_n4' => 'pGt_cl_n4', 't_gt_cl' => 'pT_gt_cl',
        'kh_th_n1' => 'pKh_th_n1', 'kh_th_n2' => 'pKh_th_n2', 'kh_th_n3' => 'pKh_th_n3',
        'kh_th_n4' => 'pKh_th_n4', 't_kh_th' => 'pT_kh_th',
    ];

    private const BOOL_FIELDS = ['tinh_kh', 'sua_kh', 'is_giam', 'is_tkh', 'ksd', 'tang_giam'];
    private const FLOAT_FIELDS = [
        'so_luong', 'st_kh', 'tl_kh', 'ng_gia_n1', 'ng_gia_n2', 'ng_gia_n3', 'ng_gia_n4',
        't_ng_gia', 'gt_kh_n1', 'gt_kh_n2', 'gt_kh_n3', 'gt_kh_n4', 't_gt_kh',
        'gt_cl_n1', 'gt_cl_n2', 'gt_cl_n3', 'gt_cl_n4', 't_gt_cl',
        'kh_th_n1', 'kh_th_n2', 'kh_th_n3', 'kh_th_n4', 't_kh_th',
    ];

    /**
     * @return Collection<int, object>
     */
    public function list(?string $maTs = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsFaGetDMTS1::call(['pMa_cty' => $companyCode]);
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

    public function findByKey(string $maTs, string $maTsTgng, ?string $maCty = null): ?object
    {
        $ma = strtoupper(trim($maTs));
        $tg = strtoupper(trim($maTsTgng));

        foreach ($this->list(null, $maCty) as $row) {
            $a = \is_array($row) ? $row : (array) $row;
            if (strtoupper(trim((string) ($a['ma_ts'] ?? ''))) === $ma
                && strtoupper(trim((string) ($a['ma_ts_tgng'] ?? ''))) === $tg) {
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
        return $this->persist(AsFaInsDmTs1::class, $data, $maCty, $user, false);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,key:string,ret:int}
     */
    public function save(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsFaUpdDmTs1::class, $data, $maCty, $user, true);
    }

    public function delete(string $maTs, string $maTsTgng, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $ret = $this->retOf(AsFaDelDMTS1::call([
            'pMa_cty'      => $companyCode,
            'pMa_ts'       => trim($maTs),
            'pMa_ts_tgng'  => trim($maTsTgng),
        ]));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá thay đổi nguyên giá '{$maTsTgng}' (pRet={$ret}).");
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
        $maTsTgng = trim((string) ($data['ma_ts_tgng'] ?? ''));
        if ('' === $maTs || '' === $maTsTgng) {
            throw new \InvalidArgumentException('Thiếu `ma_ts` / `ma_ts_tgng`.');
        }

        $payload = ['pMa_cty' => $companyCode, 'pCUser' => $user];
        foreach (self::SP_MAP as $field => $param) {
            $value = $data[$field] ?? '';
            if (\in_array($field, self::BOOL_FIELDS, true)) {
                $payload[$param] = (bool) $value;
            } elseif (\in_array($field, self::FLOAT_FIELDS, true)) {
                $payload[$param] = (float) $value;
            } else {
                $payload[$param] = trim((string) $value);
            }
        }
        // 20 param nguồn vốn phụ — gửi 0 như web.
        foreach (['pNg_gia_n10', 'pNg_gia_n20', 'pNg_gia_n30', 'pNg_gia_n40', 'pT_ng_gia0',
            'pGt_kh_n10', 'pGt_kh_n20', 'pGt_kh_n30', 'pGt_kh_n40', 'pT_gt_kh0',
            'pGt_cl_n10', 'pGt_cl_n20', 'pGt_cl_n30', 'pGt_cl_n40', 'pT_gt_cl0',
            'pKh_th_n10', 'pKh_th_n20', 'pKh_th_n30', 'pKh_th_n40', 'pT_kh_th0'] as $k) {
            $payload[$k] = 0;
        }
        if ($isEdit) {
            $payload['pLUser'] = $user;
        }

        $ret = $this->retOf($spClass::call($payload));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Lỗi lưu thay đổi nguyên giá '{$maTsTgng}' (pRet={$ret}).");
        }

        return ['ok' => true, 'key' => "{$maTs}::{$maTsTgng}", 'ret' => 0];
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
