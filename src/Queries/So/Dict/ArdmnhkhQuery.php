<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsARDelDMNHKH;
use Diepxuan\Simba\StoredProcedures\AsARGetDMNHKH;
use Diepxuan\Simba\StoredProcedures\AsARInsDMNHKH;
use Diepxuan\Simba\StoredProcedures\AsARUpdDMNHKH;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Đọc/ghi danh mục NHÓM KHÁCH HÀNG `ArDmNhKh`.
 *
 * TẦNG DÙNG CHUNG — web `So\Dict\Ardmnhkh`/`ArdmnhkhForm` và API
 * `Api\V1\So\Dict\ArdmnhkhController` đều gọi class này.
 *
 * Khoá chính: `ma_cty` + `ma_nhkh` (2 cột — đơn giản hơn `ArDmPlKh`).
 * Cột NOT NULL: `ten_nhkh`, `ksd`.
 *
 * Nguồn dữ liệu: `asARGetDMNHKH`, `asARInsDMNHKH`, `asARUpdDMNHKH`, `asARDelDMNHKH`.
 */
final class ArdmnhkhQuery
{
    use ResolvesCompany;

    /**
     * Danh sách nhóm khách hàng.
     *
     * @param null|string $search Prefix theo `ma_nhkh` (SP làm prefix, không exact)
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsARGetDMNHKH::call([
            'pMa_cty'  => $companyCode,
            'pMa_nhkh' => $search,
            'pStruct'  => '0',
        ]);
    }

    /**
     * Một nhóm theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maNhkh, ?string $maCty = null): ?object
    {
        $target = trim($maNhkh);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maNhkh, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_nhkh')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Tạo nhóm khách hàng.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_nhkh:string, ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $maNhkh = trim((string) ($data['ma_nhkh'] ?? ''));

        if ('' === $maNhkh) {
            throw new InvalidArgumentException('Thiếu `ma_nhkh` khi tạo nhóm khách hàng.');
        }

        return $this->persist(AsARInsDMNHKH::class, $maNhkh, $data, $maCty, $user);
    }

    /**
     * Cập nhật nhóm khách hàng.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_nhkh:string, ret:int}
     */
    public function update(string $maNhkh, array $data, ?string $maCty = null, string $user = ''): array
    {
        $maNhkh = trim($maNhkh);

        if ('' === $maNhkh) {
            throw new InvalidArgumentException('Thiếu `ma_nhkh` khi cập nhật nhóm khách hàng.');
        }

        return $this->persist(AsARUpdDMNHKH::class, $maNhkh, $data, $maCty, $user);
    }

    /**
     * Xoá nhóm khách hàng.
     *
     * @throws InvalidArgumentException Khi không tìm thấy
     */
    public function delete(string $maNhkh, ?string $maCty = null): bool
    {
        if (null === $this->findByCode($maNhkh, $maCty)) {
            throw new InvalidArgumentException("Không tìm thấy nhóm khách hàng '{$maNhkh}'.");
        }

        $companyCode = $this->resolveCompanyCode($maCty);

        AsARDelDMNHKH::call([
            'pMa_cty'  => $companyCode,
            'pMa_nhkh' => trim($maNhkh),
        ]);

        return true;
    }

    /**
     * Gọi SP insert/update.
     *
     * @param class-string         $class
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_nhkh:string, ret:int}
     */
    private function persist(string $class, string $maNhkh, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        /** @var Collection $result */
        $result = $class::call([
            'pMa_cty'   => $companyCode,
            'pMa_nhkh'  => $maNhkh,
            // ten_nhkh NOT NULL -> luon gui chuoi (ke ca rong).
            'pTen_nhkh' => trim((string) ($data['ten_nhkh'] ?? '')),
            'pKsd'      => !empty($data['ksd']) ? 1 : 0,
            'pLUser'    => $user,
        ]);

        $row = $result->first();
        $ret = is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_nhkh' => $maNhkh, 'ret' => (int) $ret];
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
