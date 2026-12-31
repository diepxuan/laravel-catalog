<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFaDelBHCC;
use Diepxuan\Simba\StoredProcedures\AsFaGetBHCC;
use Diepxuan\Simba\StoredProcedures\AsFaInsBHCC;
use Diepxuan\Simba\StoredProcedures\AsFaUpdBHCC;
use Illuminate\Support\Collection;

/**
 * Báo hỏng CCDC `FaBhcc` — CRUD (task 568).
 *
 * Web `Fa\Vch\Fabhcc`; SP `asFaGetBHCC` / `asFaInsBHCC` / `asFaUpdBHCC` /
 * `asFaDelBHCC`. Khoá = `ma_cc` + `id` (bản ghi sinh id tự động khi insert).
 */
final class FabhccQuery
{
    use ResolvesCompany;

    /**
     * @return Collection<int, object>
     */
    public function list(?string $maCc = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $rows = AsFaGetBHCC::call(['pMa_cty' => $companyCode]);

        $search = mb_strtolower(trim((string) $maCc));
        if ('' !== $search) {
            $rows = collect($rows)->filter(static function ($r) use ($search): bool {
                $a = \is_array($r) ? $r : (array) $r;

                return str_contains(mb_strtolower((string) ($a['ma_cc'] ?? '')), $search)
                    || str_contains(mb_strtolower((string) ($a['ten_cc'] ?? '')), $search);
            })->values();
        }

        return $rows;
    }

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        return null === $first ? [] : array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    public function find(string $id, ?string $maCty = null): ?object
    {
        $target = trim($id);
        if ('' === $target) {
            return null;
        }

        foreach ($this->list(null, $maCty) as $row) {
            $rid = is_array($row) ? ($row['id'] ?? '') : ($row->id ?? '');
            if (trim((string) $rid) === $target) {
                return \is_array($row) ? (object) $row : $row;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,id:string,ret:int}
     */
    public function insert(array $data, ?string $maCty = null, string $user = ''): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maCc = trim((string) ($data['ma_cc'] ?? ''));
        $soCt = trim((string) ($data['so_ct'] ?? ''));
        if ('' === $maCc || '' === $soCt) {
            throw new \InvalidArgumentException('Thiếu `ma_cc` hoặc `so_ct`.');
        }

        $res = AsFaInsBHCC::call([
            'pMa_cty'    => $companyCode,
            'pMa_cc'     => $maCc,
            'pstt_rec'   => trim((string) ($data['stt_rec'] ?? '')),
            'pstt_rec0'  => trim((string) ($data['stt_rec0'] ?? '')),
            'pSo_ct'     => $soCt,
            'pNgay_ct'   => trim((string) ($data['ngay_ct'] ?? '')),
            'pTen_cc'    => trim((string) ($data['ten_cc'] ?? '')),
            'pDvt'       => trim((string) ($data['dvt'] ?? '')),
            'pSo_luong'  => (float) ($data['so_luong'] ?? 0),
            'pDon_gia'   => (float) ($data['don_gia'] ?? 0),
            'pNgay_giam' => trim((string) ($data['ngay_giam'] ?? '')),
            'pmoduleid'  => 'FA',
            'pUser'      => $user,
            'pTk_cp'     => trim((string) ($data['tk_cp'] ?? '')),
            'pTk_cc'     => trim((string) ($data['tk_cc'] ?? '')),
            'pMa_bpsd'   => trim((string) ($data['ma_bpsd'] ?? '')),
            'pGt_da_Kh'  => (float) ($data['gt_da_kh'] ?? 0),
        ]);

        $ret = $this->retOf($res);
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể tạo báo hỏng (pRet={$ret}).");
        }

        return ['ok' => true, 'id' => '', 'ret' => 0];
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,id:string,ret:int}
     */
    public function save(array $data, ?string $maCty = null, string $user = ''): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maCc = trim((string) ($data['ma_cc'] ?? ''));
        $id = trim((string) ($data['id'] ?? ''));
        if ('' === $maCc || '' === $id) {
            throw new \InvalidArgumentException('Thiếu `ma_cc` hoặc `id`.');
        }

        $res = AsFaUpdBHCC::call([
            'pMa_cty'    => $companyCode,
            'pMa_cc'     => $maCc,
            'pSo_luong'  => (float) ($data['so_luong'] ?? 0),
            'pNgay_giam' => trim((string) ($data['ngay_giam'] ?? '')),
            'pUser'      => $user,
            'pID'        => $id,
            'ptk_cp'     => trim((string) ($data['tk_cp'] ?? '')),
            'pMa_bpsd'   => trim((string) ($data['ma_bpsd'] ?? '')),
            'pGt_da_Kh'  => (float) ($data['gt_da_kh'] ?? 0),
        ]);

        $ret = $this->retOf($res);
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể cập nhật (pRet={$ret}).");
        }

        return ['ok' => true, 'id' => $id, 'ret' => 0];
    }

    public function delete(string $id, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $row = $this->find($id, $maCty);
        $maCc = null !== $row ? (string) (is_array($row) ? ($row['ma_cc'] ?? '') : ($row->ma_cc ?? '')) : '';

        $res = AsFaDelBHCC::call([
            'pMa_cty' => $companyCode,
            'pMa_cc'  => $maCc,
            'pID'     => trim($id),
        ]);
        $ret = $this->retOf($res);
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá id '{$id}' (pRet={$ret}).");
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
