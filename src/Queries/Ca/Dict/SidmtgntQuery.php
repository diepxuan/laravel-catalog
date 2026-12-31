<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Ca\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSIDelDMTGNT;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMTGNT;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMTGNT;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMTGNT;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục TỶ GIÁ NGOẠI TỆ `SiDmTgNt` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Ca\Dict\Sidmtgnt` và API
 * `Api\V1\Ca\Dict\SidmtgntController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component chỉ hiển thị bảng (không có nút thêm/sửa/xoá). API đối xứng
 * 1-1 nên chỉ đọc.
 *
 * ## KHOÁ COMPOSITE 3 CỘT → URL `{ma_nt}::{ngay_tg}`
 *
 * `SiDmTgNt` có PK = `ma_cty` + `ma_nt` + `ngay_tg`
 * (simba-docs/tables/SiDmTgNt.md). Cùng một ngoại tệ có nhiều tỷ giá theo ngày.
 *
 * Dùng `::` vì `ngay_tg` chứa `-` (`2018-10-24`).
 *
 * `asSIGetDMTGNT` **chỉ nhận `pMa_cty`** → tải hết rồi lọc phía PHP.
 *
 * Dữ liệu thật: **29 dòng cty 001**, **0 dòng cty 002**.
 *
 * Nguồn dữ liệu: `asSIGetDMTGNT` (pMa_cty).
 */
class SidmtgntQuery
{
    use ResolvesCompany;

    /** Dấu phân cách các thành phần khoá trên URL. */
    public const KEY_SEPARATOR = '::';

    /**
     * Danh sách tỷ giá ngoại tệ.
     *
     * @param null|string $search Lọc theo `ma_nt` (substring, không phân biệt hoa/thường)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // SP KHONG nhan tham so search -> lay het roi loc phia PHP.
        $rows = AsSIGetDMTGNT::call([
            'pMa_cty' => $companyCode,
        ]);

        $needle = $this->lower(trim((string) ($search ?? '')));

        if ('' === $needle) {
            return $rows;
        }

        return $rows->filter(fn ($row): bool => str_contains(
            $this->lower((string) $this->value($row, 'ma_nt')),
            $needle
        ))->values();
    }

    /**
     * Một dòng tỷ giá theo **đủ 2 thành phần khoá** — khớp CHÍNH XÁC.
     *
     * @return null|object
     */
    public function findByKey(string $maNt, string $ngayTg, ?string $maCty = null): ?object
    {
        $targetNt = $this->lower(trim($maNt));
        $targetDate = $this->dateKey($ngayTg);

        if ('' === $targetNt || '' === $targetDate) {
            return null;
        }

        foreach ($this->list($maNt, $maCty) as $row) {
            if ($this->lower(trim((string) $this->value($row, 'ma_nt'))) !== $targetNt) {
                continue;
            }

            if ($this->dateKey((string) $this->value($row, 'ngay_tg')) !== $targetDate) {
                continue;
            }

            return $row;
        }

        return null;
    }

    /**
     * Chuẩn hoá ngày thành `Y-m-d` — để so khớp khoá ổn định.
     */
    private function dateKey(string $value): string
    {
        $value = trim($value);

        if ('' === $value) {
            return '';
        }

        $ts = strtotime($value);

        return false === $ts ? $value : date('Y-m-d', $ts);
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }

    private function lower(string $value): string
    {
        return mb_strtolower($value, 'UTF-8');
    }

    /**
     * Tạo tỷ giá (asSIInsDMTGNT) — task 538.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,key:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsSIInsDMTGNT::class, $data, $maCty, $user);
    }

    /**
     * Cập nhật tỷ giá (asSIUpdDMTGNT) — task 538.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,key:string,ret:int}
     */
    public function update(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsSIUpdDMTGNT::class, $data, $maCty, $user);
    }

    /**
     * Xoá tỷ giá (asSIDelDMTGNT) — task 538.
     */
    public function delete(string $maNt, string $ngayTg, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsSIDelDMTGNT::call([
            'pMa_cty'  => $companyCode,
            'pMa_nt'   => trim($maNt),
            'pNgay_tg' => trim($ngayTg),
        ]);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá tỷ giá '{$maNt} {$ngayTg}' (pRet={$ret}).");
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

        $maNt = trim((string) ($data['ma_nt'] ?? ''));
        $ngayTg = trim((string) ($data['ngay_tg'] ?? ''));
        if ('' === $maNt || '' === $ngayTg) {
            throw new \InvalidArgumentException('Thiếu `ma_nt` / `ngay_tg`.');
        }

        $res = $spClass::call([
            'pMa_cty'  => $companyCode,
            'pMa_nt'   => $maNt,
            'pNgay_tg' => $ngayTg,
            'pTy_gia'  => (float) ($data['ty_gia'] ?? 0),
            'pLUser'   => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'key' => "{$maNt}::{$ngayTg}", 'ret' => (int) $ret];
    }
}
