<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSIDelDMHD;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMHD;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMHD;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMHD;
use Illuminate\Support\Collection;

/**
 * Danh mục HỢP ĐỒNG `SiDmHd` — dùng chung 3 module SO/PO/IN (task 570).
 *
 * Web `So\Dict\Sidmhd` dùng chung bảng cho 3 phân hệ; API tạo bộ 3 controller
 * kế thừa controller SO (khác `module()`).
 *
 * Nguồn dữ liệu: `asSIGetDMHD` / `asSIInsDMHD` / `asSIUpdDMHD` / `asSIDelDMHD`.
 */
final class SidmhdQuery
{
    use ResolvesCompany;

    /**
     * Danh sách hợp đồng.
     *
     * @param array<string, mixed> $q
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null, ?string $module = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMHD::call([
            'pMa_cty'  => $companyCode,
            'pMa_hd'   => trim((string) ($q['search'] ?? $q['ma_hd'] ?? '')),
            'pStruct'  => '0',
        ]);
    }

    /**
     * Tìm đúng 1 hợp đồng theo mã (khớp chính xác).
     */
    public function findByCode(string $maHd, ?string $maCty = null): ?object
    {
        $target = strtoupper(trim($maHd));
        if ('' === $target) {
            return null;
        }

        foreach ($this->list(['search' => $maHd], $maCty) as $row) {
            $code = is_array($row) ? ($row['ma_hd'] ?? $row['MA_HD'] ?? '') : ($row->ma_hd ?? $row->MA_HD ?? '');
            if (strtoupper(trim((string) $code)) === $target) {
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
        if (null === $first) {
            return [];
        }

        return array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    /**
     * Tạo hợp đồng (asSIInsDMHD) — task 570.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_hd:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim((string) ($data['ma_hd'] ?? '')));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_hd`.');
        }

        return $this->persist(AsSIInsDMHD::class, $ma, $data, $maCty, $user);
    }

    /**
     * Cập nhật (asSIUpdDMHD) — task 570.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_hd:string,ret:int}
     */
    public function update(string $maHd, array $data, ?string $maCty = null, string $user = ''): array
    {
        $ma = strtoupper(trim($maHd));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_hd`.');
        }

        return $this->persist(AsSIUpdDMHD::class, $ma, $data, $maCty, $user);
    }

    /**
     * Xoá hợp đồng (asSIDelDMHD) — task 570.
     */
    public function delete(string $maHd, ?string $maCty = null): bool
    {
        $ma = strtoupper(trim($maHd));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsSIDelDMHD::call(['pMa_cty' => $companyCode, 'pMa_hd' => $ma]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá '{$ma}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_hd:string,ret:int}
     */
    private function persist(string $spClass, string $ma, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'   => $companyCode,
            'pMa_hd'    => $ma,
            'pSo_hd'    => trim((string) ($data['so_hd'] ?? '')),
            'pMa_nhhd'  => trim((string) ($data['ma_nhhd'] ?? '')),
            'pLoai'     => trim((string) ($data['loai'] ?? '')),
            'pNgay_hd'  => trim((string) ($data['ngay_hd'] ?? '')),
            'pNgay_hh'  => trim((string) ($data['ngay_hh'] ?? '')),
            'pTen_hd'   => trim((string) ($data['ten_hd'] ?? '')),
            'pMa_kh'    => trim((string) ($data['ma_kh'] ?? '')),
            'pNoi_dung' => trim((string) ($data['noi_dung'] ?? '')),
            'pMa_nt'    => trim((string) ($data['ma_nt'] ?? '')),
            'pTien'     => (float) ($data['tien'] ?? 0),
            'pTien_nt'  => (float) ($data['tien_nt'] ?? 0),
            'pKsd'      => (bool) ($data['ksd'] ?? true),
            'pLUser'    => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_hd' => $ma, 'ret' => (int) $ret];
    }
}
