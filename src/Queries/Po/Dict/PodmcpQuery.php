<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Queries\Po\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsPODelDMCP;
use Diepxuan\Simba\StoredProcedures\AsPOGetDMCP;
use Diepxuan\Simba\StoredProcedures\AsPOInsDMCP;
use Diepxuan\Simba\StoredProcedures\AsPOUpdDMCP;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Đọc/ghi danh mục CHI PHÍ MUA HÀNG `PoDmCp`.
 *
 * TẦNG DÙNG CHUNG — web `Po\Dict\Podmcp` và API `Api\V1\Po\Dict\PodmcpController`
 * đều gọi class này.
 *
 * Khoá chính: `ma_cty` + `ma_cp`.
 * Cột NOT NULL: `ten_cp` (NVARCHAR 100), `tt_pb` (NVARCHAR 1, default `'1'`), `ksd`.
 *
 * Nguồn dữ liệu: `asPOGetDMCP`, `asPOInsDMCP`, `asPOUpdDMCP`, `asPODelDMCP`.
 */
final class PodmcpQuery
{
    use ResolvesCompany;

    /** Giá trị mặc định của `tt_pb` (tiêu thức phân bổ) — theo simba-docs. */
    private const DEFAULT_TT_PB = '1';

    /**
     * Danh sách chi phí mua hàng.
     *
     * @param null|string $search Prefix theo `ma_cp` (SP làm prefix, không exact)
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // Web truyen null khi khong search (khong phai '').
        return AsPOGetDMCP::call([
            'pMa_cty' => $companyCode,
            'pMa_cp'  => null === $search || '' === trim($search) ? null : trim($search),
            'pStruct' => '0',
        ]);
    }

    /**
     * Một chi phí theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maCp, ?string $maCty = null): ?object
    {
        $target = trim($maCp);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maCp, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_cp')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Tạo chi phí mua hàng.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_cp:string, ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $maCp = trim((string) ($data['ma_cp'] ?? ''));

        if ('' === $maCp) {
            throw new InvalidArgumentException('Thiếu `ma_cp` khi tạo chi phí mua hàng.');
        }

        return $this->persist(AsPOInsDMCP::class, $maCp, $data, $maCty, $user);
    }

    /**
     * Cập nhật chi phí mua hàng.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_cp:string, ret:int}
     */
    public function update(string $maCp, array $data, ?string $maCty = null, string $user = ''): array
    {
        $maCp = trim($maCp);

        if ('' === $maCp) {
            throw new InvalidArgumentException('Thiếu `ma_cp` khi cập nhật chi phí mua hàng.');
        }

        return $this->persist(AsPOUpdDMCP::class, $maCp, $data, $maCty, $user);
    }

    /**
     * Xoá chi phí mua hàng.
     *
     * @throws InvalidArgumentException Khi không tìm thấy
     */
    public function delete(string $maCp, ?string $maCty = null): bool
    {
        if (null === $this->findByCode($maCp, $maCty)) {
            throw new InvalidArgumentException("Không tìm thấy chi phí '{$maCp}'.");
        }

        $companyCode = $this->resolveCompanyCode($maCty);

        AsPODelDMCP::call([
            'pMa_cty' => $companyCode,
            'pMa_cp'  => trim($maCp),
        ]);

        return true;
    }

    /**
     * Gọi SP insert/update.
     *
     * @param class-string         $class
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_cp:string, ret:int}
     */
    private function persist(string $class, string $maCp, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // tt_pb la NVARCHAR(1) NOT NULL, default '1' -> khong duoc rong.
        $ttPb = trim((string) ($data['tt_pb'] ?? ''));

        /** @var Collection $result */
        $result = $class::call([
            'pMa_cty' => $companyCode,
            'pMa_cp'  => $maCp,
            // ten_cp NOT NULL -> luon gui chuoi (ke ca rong).
            'pTen_cp' => trim((string) ($data['ten_cp'] ?? '')),
            'pTt_pb'  => '' === $ttPb ? self::DEFAULT_TT_PB : mb_substr($ttPb, 0, 1, 'UTF-8'),
            'pKsd'    => !empty($data['ksd']) ? 1 : 0,
            'pLUser'  => $user,
        ]);

        $row = $result->first();
        $ret = is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_cp' => $maCp, 'ret' => (int) $ret];
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
