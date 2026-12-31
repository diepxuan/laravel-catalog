<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLDelBudget;
use Diepxuan\Simba\StoredProcedures\AsGLGetBudget;
use Diepxuan\Simba\StoredProcedures\AsGLInsBudget;
use Diepxuan\Simba\StoredProcedures\AsGLUpdBudget;
use Illuminate\Support\Collection;

/**
 * Kế hoạch ngân sách GLBudget (12 tháng) — CRUD (task 558).
 *
 * Web `Gl\Vch\Glbudget`; SP `asGLGet/Ins/Upd/DelBudget`. Khoá: `stt_rec`.
 */
final class GlbudgetQuery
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
        $tk = trim((string) ($q['tk'] ?? $q['ma_tk'] ?? ''));

        return AsGLGetBudget::call([
            'pMa_cty'    => $companyCode,
            'pNam'       => '' !== $nam ? (int) $nam : null,
            'pStt_rec'   => null,
            'pMa_tk'     => '' !== $tk ? $tk : null,
            'pMa_tk_du'  => null,
            'pMa_bp'     => null,
            'pMa_phi'    => null,
            'pMa_spct'   => null,
            'pTtps_no_co' => null,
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

        foreach ($this->list([], $maCty) as $row) {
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
        return $this->persist(AsGLInsBudget::class, $data, $maCty, $user);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt_rec:string,ret:int}
     */
    public function save(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsGLUpdBudget::class, $data, $maCty, $user);
    }

    public function delete(string $sttRec, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsGLDelBudget::call(['pStt_rec' => trim($sttRec), 'pMa_cty' => $companyCode]);
        $ret = $this->retOf($res);
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá ngân sách '{$sttRec}' (pRet={$ret}).");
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

        $nam = (int) ($data['nam'] ?? 0);
        $tk = trim((string) ($data['tk'] ?? ''));
        if ($nam <= 0 || '' === $tk) {
            throw new \InvalidArgumentException('Thiếu `nam` hoặc `tk`.');
        }

        $payload = [
            'pStt_rec'     => trim((string) ($data['stt_rec'] ?? '')),
            'pMa_cty'      => $companyCode,
            'pNam'         => $nam,
            'pTk'          => $tk,
            'pTk_du'       => trim((string) ($data['tk_du'] ?? '')),
            'pTtps_no_co'  => trim((string) ($data['ttps_no_co'] ?? '')),
            'pMa_bp'       => trim((string) ($data['ma_bp'] ?? '')),
            'pMa_phi'      => trim((string) ($data['ma_phi'] ?? '')),
            'pMa_spct'     => trim((string) ($data['ma_spct'] ?? '')),
            'pUser'        => $user,
        ];
        for ($i = 1; $i <= 12; ++$i) {
            $payload['pT'.$i] = (float) ($data['t'.$i] ?? 0);
        }

        $ret = $this->retOf($spClass::call($payload));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Lỗi lưu ngân sách năm {$nam} (pRet={$ret}).");
        }

        return ['ok' => true, 'stt_rec' => (string) ($data['stt_rec'] ?? ''), 'ret' => 0];
    }

    private function retOf(mixed $res): int
    {
        $first = \is_object($res) && method_exists($res, 'first') ? $res->first() : $res;
        if (\is_array($first)) {
            return (int) ($first['pRet'] ?? 0);
        }

        return (int) (is_object($first) ? ($first->pRet ?? 0) : 0);
    }
}
