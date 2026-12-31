<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Fa\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFaDelDMCC;
use Diepxuan\Simba\StoredProcedures\AsFaGetDMCC;
use Diepxuan\Simba\StoredProcedures\AsFaInsDMCC;
use Diepxuan\Simba\StoredProcedures\AsFaUpdDMCC;
use Illuminate\Support\Collection;

/**
 * Sổ công cụ dụng cụ `FaDmcc` — CRUD (task 567).
 *
 * Web `Fa\Vch\Fadmcc`; SP `asFaGet/Ins/Upd/DelDMCC`.
 * Khoá nghiệp vụ: `ma_cc` + `stt_rec`.
 */
final class FadmccQuery
{
    use ResolvesCompany;

    /**
     * @return Collection<int, object>
     */
    public function list(?string $maCc = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsFaGetDMCC::call([
            'pMa_cty' => $companyCode,
            'pMa_cc'  => trim((string) $maCc),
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

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt_rec:string,ret:int}
     */
    public function insert(array $data, ?string $maCty = null, string $user = ''): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maCc = trim((string) ($data['ma_cc'] ?? ''));
        $soCt = trim((string) ($data['so_ct'] ?? ''));
        $ngayCt = trim((string) ($data['ngay_ct'] ?? ''));
        if ('' === $maCc || '' === $soCt || '' === $ngayCt) {
            throw new \InvalidArgumentException('Thiếu `ma_cc`, `so_ct` hoặc `ngay_ct`.');
        }

        $res = AsFaInsDMCC::call($this->payload($companyCode, $data, $user));
        $ret = $this->retOf($res);
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể tạo sổ CCDC (pRet={$ret}).");
        }

        return ['ok' => true, 'stt_rec' => (string) ($data['stt_rec'] ?? ''), 'ret' => 0];
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt_rec:string,ret:int}
     */
    public function save(array $data, ?string $maCty = null, string $user = ''): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $sttRec = trim((string) ($data['stt_rec'] ?? ''));
        if ('' === $sttRec) {
            throw new \InvalidArgumentException('Thiếu `stt_rec`.');
        }

        $payload = $this->payload($companyCode, $data, $user);
        // asFaUpdDMCC có thêm 3 param.
        $payload['pStt_rec0'] = $sttRec;
        $payload['pModuleid'] = 'FA';
        $payload['pID'] = $sttRec;

        $ret = $this->retOf(AsFaUpdDMCC::call($payload));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể cập nhật sổ CCDC (pRet={$ret}).");
        }

        return ['ok' => true, 'stt_rec' => $sttRec, 'ret' => 0];
    }

    public function delete(string $sttRec, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $row = $this->findBySttRec($sttRec, $maCty);
        $maCc = null !== $row ? (string) (is_array($row) ? ($row['ma_cc'] ?? '') : ($row->ma_cc ?? '')) : '';

        $ret = $this->retOf(AsFaDelDMCC::call([
            'pMa_cty'  => $companyCode,
            'pMa_cc'    => $maCc,
            'pStt_rec'  => trim($sttRec),
        ]));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá '{$sttRec}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    private function payload(string $companyCode, array $data, string $user): array
    {
        return [
            'pMa_cty'    => $companyCode,
            'pStt_rec'   => trim((string) ($data['stt_rec'] ?? '')),
            'pMa_cc'     => trim((string) ($data['ma_cc'] ?? '')),
            'pSo_ct'     => trim((string) ($data['so_ct'] ?? '')),
            'pNgay_ct'   => trim((string) ($data['ngay_ct'] ?? '')),
            'pTen_cc'    => trim((string) ($data['ten_cc'] ?? '')),
            'pDvt'       => trim((string) ($data['dvt'] ?? '')),
            'pSo_luong'  => (float) ($data['so_luong'] ?? 0),
            'pDon_gia'   => (float) ($data['don_gia'] ?? 0),
            'pNg_gia'    => (float) ($data['ng_gia'] ?? 0),
            'pGt_da_kh'  => (float) ($data['gt_da_kh'] ?? 0),
            'pGt_cl'     => (float) ($data['gt_cl'] ?? 0),
            'pKy_pb'     => (float) ($data['ky_pb'] ?? 0),
            'pSo_ky'     => (float) ($data['so_ky'] ?? 0),
            'pKh_ky'     => (float) ($data['kh_ky'] ?? 0),
            'pNgay_bdkh' => trim((string) ($data['ngay_bdkh'] ?? '')),
            'pNgay_gt_cl' => trim((string) ($data['ngay_gt_cl'] ?? '')),
            'pTk_cc'     => trim((string) ($data['tk_cc'] ?? '')),
            'pTk_cp'     => trim((string) ($data['tk_cp'] ?? '')),
            'pMa_bpsd'   => trim((string) ($data['ma_bpsd'] ?? '')),
            'pMa_spct'   => trim((string) ($data['ma_spct'] ?? '')),
            'pMa_phi'    => trim((string) ($data['ma_phi'] ?? '')),
            'pTinh_kh'   => (bool) ($data['tinh_kh'] ?? false),
            'pSua_kh'    => (bool) ($data['sua_kh'] ?? false),
            'pCUser'     => $user,
        ];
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
