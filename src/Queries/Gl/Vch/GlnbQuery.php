<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLDelNB;
use Diepxuan\Simba\StoredProcedures\AsGLGetNB;
use Diepxuan\Simba\StoredProcedures\AsGLInsNB;
use Diepxuan\Simba\StoredProcedures\AsGLUpdNB;
use Illuminate\Support\Collection;

/**
 * Chứng từ ngoại bảng NB1 `GlNb` — CRUD (task 561).
 *
 * Web `Gl\Vch\Glnb`; SP `asGLGetNB` / `asGLInsNB` / `asGLUpdNB` / `asGLDelNB`.
 * Khoá: `stt_rec`.
 */
final class GlnbQuery
{
    use ResolvesCompany;

    /**
     * @return Collection<int, object>
     */
    public function list(?string $sttRec = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsGLGetNB::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim((string) $sttRec),
            'pStruct'  => '0',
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

    public function findBySttRec(string $sttRec, ?string $maCty = null): ?object
    {
        $target = trim($sttRec);
        if ('' === $target) {
            return null;
        }

        foreach ($this->list(null, $maCty) as $row) {
            $rid = is_array($row) ? ($row['stt_rec'] ?? '') : ($row->stt_rec ?? '');
            if (trim((string) $rid) === $target) {
                return \is_array($row) ? (object) $row : $row;
            }
        }

        return null;
    }

    public function find(string $sttRec, ?string $maCty = null): ?object
    {
        return $this->findBySttRec($sttRec, $maCty);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt_rec:string,ret:int}
     */
    public function insert(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsGLInsNB::class, $data, $maCty, $user);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt_rec:string,ret:int}
     */
    public function save(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsGLUpdNB::class, $data, $maCty, $user);
    }

    public function delete(string $sttRec, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsGLDelNB::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
        ]);
        $first = \is_object($res) && method_exists($res, 'first') ? $res->first() : $res;
        $ret = \is_array($first) ? (int) ($first['pRet'] ?? 0) : (int) (is_object($first) ? ($first->pRet ?? 0) : 0);
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá chứng từ NB '{$sttRec}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt_rec:string,ret:int}
     */
    private function persist(string $spClass, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $soCt = trim((string) ($data['so_ct'] ?? ''));
        $ngayCt = trim((string) ($data['ngay_ct'] ?? ''));
        $tk = trim((string) ($data['tk'] ?? ''));
        if ('' === $soCt || '' === $ngayCt || '' === $tk) {
            throw new \InvalidArgumentException('Thiếu `so_ct`, `ngay_ct` hoặc `tk`.');
        }

        $res = $spClass::call([
            'pMa_cty'    => $companyCode,
            'pMa_ct'     => trim((string) ($data['ma_ct'] ?? '')),
            'pStt_rec'   => trim((string) ($data['stt_rec'] ?? '')),
            'pSo_ct'     => $soCt,
            'pNgay_ct'   => $ngayCt,
            'pMa_nt'     => trim((string) ($data['ma_nt'] ?? '')),
            'pTy_gia'    => (float) ($data['ty_gia'] ?? 0),
            'pTk'        => $tk,
            'pDien_giai' => trim((string) ($data['dien_giai'] ?? '')),
            'pPs_co'     => (float) ($data['ps_co'] ?? 0),
            'pPs_co_nt'  => (float) ($data['ps_co_nt'] ?? 0),
            'pPs_no'     => (float) ($data['ps_no'] ?? 0),
            'pPs_no_nt'  => (float) ($data['ps_no_nt'] ?? 0),
            'pLUser'     => $user,
        ]);
        $first = \is_object($res) && method_exists($res, 'first') ? $res->first() : $res;
        $ret = \is_array($first) ? (int) ($first['pRet'] ?? 0) : (int) (is_object($first) ? ($first->pRet ?? 0) : 0);
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Lỗi lưu chứng từ NB (pRet={$ret}).");
        }

        return ['ok' => true, 'stt_rec' => (string) ($data['stt_rec'] ?? ''), 'ret' => 0];
    }
}
