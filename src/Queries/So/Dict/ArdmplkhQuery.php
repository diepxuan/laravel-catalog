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
use Diepxuan\Simba\StoredProcedures\AsARDelDMPLKH;
use Diepxuan\Simba\StoredProcedures\AsARGetDMPLKH;
use Diepxuan\Simba\StoredProcedures\AsARInsDMPLKH;
use Diepxuan\Simba\StoredProcedures\AsARUpdDMPLKH;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Đọc/ghi danh mục PHÂN LOẠI KHÁCH HÀNG `ArDmPlKh`.
 *
 * TẦNG DÙNG CHUNG — web `So\Dict\Ardmplkh`/`ArdmplkhEdit` và API
 * `Api\V1\So\Dict\ArdmplkhController` đều gọi class này.
 *
 * ## KHOÁ CHÍNH ĐẶC BIỆT — 3 CỘT
 *
 * `ArDmPlKh` có khoá chính **composite 3 cột**: `ma_cty` + `ma_plkh` + `loai`
 * (simba-docs/tables/ArDmPlKh.md). Nghĩa là **cùng một `ma_plkh` có thể tồn tại
 * nhiều bản ghi với `loai` khác nhau**.
 *
 * Hệ quả thiết kế:
 * - URL chi tiết phải chứa cả `ma_plkh` và `loai`:
 *   `GET /api/v1/so/dict/ardmplkh/{ma_plkh}-{loai}`
 * - `findByCode()` nhận cả 2 thành phần khoá.
 * - `delete()` / `update()` phải chỉ rõ `loai` — nếu không sẽ sửa/xoá nhầm bản ghi.
 *
 * `loai` là `NVARCHAR(1)` nhưng web coi là `int` (`filterLoai`). Query nhận
 * **cả hai** dạng và chuẩn hoá về chuỗi 1 ký tự để khớp cột.
 *
 * Nguồn dữ liệu: `asARGetDMPLKH`, `asARInsDMPLKH`, `asARUpdDMPLKH`, `asARDelDMPLKH`.
 */
final class ArdmplkhQuery
{
    use ResolvesCompany;

    /** Dấu phân cách `ma_plkh` và `loai` trên URL. */
    public const KEY_SEPARATOR = '-';

    /**
     * Danh sách phân loại khách hàng.
     *
     * @param null|string $search Prefix theo `ma_plkh` (SP làm prefix, không exact)
     * @param null|int    $loai   Lọc theo loại (null = tất cả)
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?int $loai = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $rows = AsARGetDMPLKH::call([
            'pMa_cty'  => $companyCode,
            'pMa_plkh' => $search,
            'pStruct'  => '0',
            'pLoai'    => null === $loai ? null : (string) $loai,
        ]);

        // SP co the tra ca 2 loai khi pLoai null -> loc lai cho chac chan.
        if (null === $loai) {
            return $rows;
        }

        $expected = (string) $loai;

        return $rows->filter(
            fn ($row): bool => trim((string) $this->value($row, 'loai')) === $expected
        )->values();
    }

    /**
     * Một phân loại theo **cả 2 thành phần khoá** — khớp CHÍNH XÁC.
     *
     * @return null|object
     */
    public function findByCode(string $maPlkh, int|string $loai, ?string $maCty = null): ?object
    {
        $targetMa = trim($maPlkh);
        $targetLoai = trim((string) $loai);

        if ('' === $targetMa) {
            return null;
        }

        foreach ($this->list($maPlkh, null, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_plkh')) === $targetMa
                && trim((string) $this->value($row, 'loai')) === $targetLoai) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Tạo phân loại.
     *
     * @param array<string, mixed> $data Phải có `ma_plkh` và `loai`
     *
     * @return array{ok:bool, ma_plkh:string, loai:string, ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $maPlkh = trim((string) ($data['ma_plkh'] ?? ''));
        $loai   = trim((string) ($data['loai'] ?? ''));

        if ('' === $maPlkh) {
            throw new InvalidArgumentException('Thiếu `ma_plkh` khi tạo phân loại khách hàng.');
        }

        if ('' === $loai) {
            throw new InvalidArgumentException(
                'Thiếu `loai` khi tạo phân loại khách hàng — đây là thành phần khoá chính.'
            );
        }

        return $this->persist(AsARInsDMPLKH::class, $maPlkh, $loai, $data, $maCty, $user);
    }

    /**
     * Cập nhật phân loại.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_plkh:string, loai:string, ret:int}
     */
    public function update(string $maPlkh, int|string $loai, array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsARUpdDMPLKH::class, trim($maPlkh), trim((string) $loai), $data, $maCty, $user);
    }

    /**
     * Xoá phân loại — phải chỉ rõ `loai` (khoá chính 3 cột).
     *
     * @throws InvalidArgumentException Khi không tìm thấy
     */
    public function delete(string $maPlkh, int|string $loai, ?string $maCty = null): bool
    {
        if (null === $this->findByCode($maPlkh, $loai, $maCty)) {
            throw new InvalidArgumentException(
                "Không tìm thấy phân loại '{$maPlkh}' loại '{$loai}'."
            );
        }

        $companyCode = $this->resolveCompanyCode($maCty);

        AsARDelDMPLKH::call([
            'pMa_cty'  => $companyCode,
            'pMa_plkh' => trim($maPlkh),
            'pLoai'    => trim((string) $loai),
        ]);

        return true;
    }

    /**
     * Gọi SP insert/update.
     *
     * @param class-string         $class
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_plkh:string, loai:string, ret:int}
     */
    private function persist(
        string $class,
        string $maPlkh,
        string $loai,
        array $data,
        ?string $maCty,
        string $user,
    ): array {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        /** @var Collection $result */
        $result = $class::call([
            'pMa_cty'   => $companyCode,
            'pMa_plkh'  => $maPlkh,
            // ten_plkh NOT NULL -> luon gui chuoi (ke ca rong).
            'pTen_plkh' => trim((string) ($data['ten_plkh'] ?? '')),
            'pLoai'     => $loai,
            'pKsd'      => !empty($data['ksd']) ? 1 : 0,
            'pLUser'    => $user,
        ]);

        $row = $result->first();
        $ret = is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return [
            'ok'      => 0 === (int) $ret,
            'ma_plkh' => $maPlkh,
            'loai'    => $loai,
            'ret'     => (int) $ret,
        ];
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
