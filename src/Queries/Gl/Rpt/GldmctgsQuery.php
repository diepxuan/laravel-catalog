<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLDelDMCTGS;
use Diepxuan\Simba\StoredProcedures\AsGLGetDMCTGS;
use Diepxuan\Simba\StoredProcedures\AsGLInsDMCTGS;
use Diepxuan\Simba\StoredProcedures\AsGLUpdDMCTGS;
use Illuminate\Support\Collection;

/**
 * Đọc KHAI BÁO CÁCH ĐÁNH CHỨNG TỪ GHI SỔ `GlDmCtgs` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Rpt\Gldmctgs` (extends `AbstractReport`) và API
 * `Api\V1\Gl\Rpt\GldmctgsController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web là **báo cáo** (report shell) — chỉ hiển thị bảng + xuất CSV, không có
 * nút thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## SP KHÔNG có tham số ngày
 *
 * `asGLGetDMCTGS` (pMa_cty, pMa_ct) — không nhận `pNgay1`/`pNgay2` như đa số
 * báo cáo khác. Web override `validateReport()` để bỏ validation ngày; API chỉ
 * có tham số `?ma_ct=`.
 *
 * ## Dữ liệu thật
 *
 * **26 dòng** ở **cả 2 công ty** (001 và 002).
 *
 * Cột: tag, ma_cty, ma_ct, tk, ten_tk, ten_ctgs, so_hieu, ngay, stt, ksd,
 * cuser, cdate, luser, ldate.
 *
 * Nguồn dữ liệu: `asGLGetDMCTGS` (pMa_cty, pMa_ct).
 */
class GldmctgsQuery
{
    use ResolvesCompany;

    /**
     * Danh sách khai báo cách đánh chứng từ.
     *
     * @param null|string $maCt Prefix theo `ma_ct`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $maCt = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsGLGetDMCTGS::call([
            'pMa_cty' => $companyCode,
            'pMa_ct'  => trim((string) ($maCt ?? '')),
        ]);
    }

    /**
     * Các tên cột của dữ liệu (từ dòng đầu tiên).
     *
     * Báo cáo trả cột động theo SP — API trả `columns` để client dựng bảng.
     *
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
     * Một dòng theo `tag` — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByTag(string $tag, ?string $maCt = null, ?string $maCty = null): ?object
    {
        $target = trim($tag);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maCt, $maCty) as $row) {
            if (trim((string) $this->value($row, 'tag')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Chuyển Collection object thành mảng thuần để serialize JSON.
     *
     * @return list<array<string, mixed>>
     */
    public function toRows(Collection $rows): array
    {
        $result = [];

        foreach ($rows as $row) {
            $result[] = \is_array($row) ? $row : get_object_vars($row);
        }

        return $result;
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }

    /**
     * Tạo khai báo CTGS (asGLInsDMCTGS) — task 553.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_ct:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $maCt = trim((string) ($data['ma_ct'] ?? ''));
        if ('' === $maCt) {
            throw new \InvalidArgumentException('Thiếu `ma_ct`.');
        }

        return $this->persist(AsGLInsDMCTGS::class, $data, $maCty, $user);
    }

    /**
     * Cập nhật khai báo CTGS (asGLUpdDMCTGS) — task 553.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_ct:string,ret:int}
     */
    public function update(string $maCt, array $data, ?string $maCty = null, string $user = ''): array
    {
        $data['ma_ct'] = $maCt;

        return $this->persist(AsGLUpdDMCTGS::class, $data, $maCty, $user);
    }

    /**
     * Xoá khai báo CTGS (asGLDelDMCTGS) — task 553.
     */
    public function delete(string $maCt, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsGLDelDMCTGS::call(['pMa_cty' => $companyCode, 'pMa_ct' => trim($maCt)]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá CTGS '{$maCt}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_ct:string,ret:int}
     */
    private function persist(string $spClass, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maCt = trim((string) ($data['ma_ct'] ?? ''));
        if ('' === $maCt) {
            throw new \InvalidArgumentException('Thiếu `ma_ct`.');
        }

        $res = $spClass::call([
            'pMa_cty'   => $companyCode,
            'pMa_ct'    => $maCt,
            'pTk'       => trim((string) ($data['tk'] ?? '')),
            'pTen_ctgs' => trim((string) ($data['ten_ctgs'] ?? '')),
            'pSo_hieu'  => trim((string) ($data['so_hieu'] ?? '')),
            'pNgay'     => (int) ($data['ngay'] ?? 0),
            'pStt'      => (int) ($data['stt'] ?? 0),
            'pKsd'      => (bool) ($data['ksd'] ?? true),
            'pLUser'    => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_ct' => $maCt, 'ret' => (int) $ret];
    }
}
