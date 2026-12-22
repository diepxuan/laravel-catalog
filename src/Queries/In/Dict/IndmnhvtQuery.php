<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\In\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINDelDMNHVT;
use Diepxuan\Simba\StoredProcedures\AsINGetDMNHVT;
use Diepxuan\Simba\StoredProcedures\AsINInsDMNHVT;
use Diepxuan\Simba\StoredProcedures\AsINUpdDMNHVT;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Đọc/ghi danh mục NHÓM VẬT TƯ `InDmNhvt` (phân cấp).
 *
 * TẦNG DÙNG CHUNG — web `In\Dict\Indmnhvt` và API
 * `Api\V1\In\Dict\IndmnhvtController` đều gọi class này.
 *
 * Khoá chính: `ma_cty` + `ma_nhvt`.
 *
 * ## Đặc thù: cây phân cấp
 *
 * `InDmNhvt` là danh mục **phân cấp** — mỗi nhóm có:
 * - `cap`: cấp trong cây (INT)
 * - `stt_nhom`: số thứ tự nhóm (NVARCHAR 18)
 * - `nhom_me`: mã nhóm cha (NVARCHAR 8) — rỗng nếu là nhóm gốc
 *
 * `asINGetDMNHVT` nhận `pStruct` để trả dạng cây hay dạng phẳng — web truyền
 * `pStruct` từ tham số của component (mặc định `null`).
 *
 * Nguồn dữ liệu: `asINGetDMNHVT`, `asINInsDMNHVT`, `asINUpdDMNHVT`, `asINDelDMNHVT`.
 */
final class IndmnhvtQuery
{
    use ResolvesCompany;

    /**
     * Danh sách nhóm vật tư.
     *
     * @param null|string $search Prefix theo `ma_nhvt` (SP làm prefix, không exact)
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // KHONG truyen pStruct: web cung khong truyen (component mount() de
        // null). Truyen '1' lam SP tra RONG (0 dong) — da kiem chung.
        return AsINGetDMNHVT::call([
            'pMa_cty'  => $companyCode,
            'pMa_nhvt' => $search,
        ]);
    }

    /**
     * Một nhóm theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maNhvt, ?string $maCty = null): ?object
    {
        $target = trim($maNhvt);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maNhvt, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_nhvt')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Tạo nhóm vật tư.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_nhvt:string, ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $maNhvt = trim((string) ($data['ma_nhvt'] ?? ''));

        if ('' === $maNhvt) {
            throw new InvalidArgumentException('Thiếu `ma_nhvt` khi tạo nhóm vật tư.');
        }

        return $this->persist(AsINInsDMNHVT::class, $maNhvt, $data, $maCty, $user);
    }

    /**
     * Cập nhật nhóm vật tư.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_nhvt:string, ret:int}
     */
    public function update(string $maNhvt, array $data, ?string $maCty = null, string $user = ''): array
    {
        $maNhvt = trim($maNhvt);

        if ('' === $maNhvt) {
            throw new InvalidArgumentException('Thiếu `ma_nhvt` khi cập nhật nhóm vật tư.');
        }

        return $this->persist(AsINUpdDMNHVT::class, $maNhvt, $data, $maCty, $user);
    }

    /**
     * Xoá nhóm vật tư.
     *
     * @throws InvalidArgumentException Khi không tìm thấy
     */
    public function delete(string $maNhvt, ?string $maCty = null): bool
    {
        if (null === $this->findByCode($maNhvt, $maCty)) {
            throw new InvalidArgumentException("Không tìm thấy nhóm vật tư '{$maNhvt}'.");
        }

        $companyCode = $this->resolveCompanyCode($maCty);

        AsINDelDMNHVT::call([
            'pMa_cty'  => $companyCode,
            'pMa_nhvt' => trim($maNhvt),
        ]);

        return true;
    }

    /**
     * Gọi SP insert/update.
     *
     * `InDmNhvt` có 13 cột NOT NULL — gửi đủ để tránh NULL ngoài ý muốn
     * (simba-docs/tables/InDmNhvt.md).
     *
     * @param class-string         $class
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_nhvt:string, ret:int}
     */
    private function persist(string $class, string $maNhvt, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        /** @var Collection $result */
        $result = $class::call([
            'pMa_cty'   => $companyCode,
            'pMa_nhvt'  => $maNhvt,
            // ten_nhvt NOT NULL -> luon gui chuoi (ke ca rong).
            'pTen_nhvt' => trim((string) ($data['ten_nhvt'] ?? '')),
            'pCap'      => (int) ($data['cap'] ?? 0),
            'pStt_nhom' => trim((string) ($data['stt_nhom'] ?? '')),
            'pNhom_me'  => trim((string) ($data['nhom_me'] ?? '')),
            // cong_sl BIT NOT NULL default 1 (khong bat khong tich luy luong)
            'pCong_sl'  => (int) ($data['cong_sl'] ?? 1),
            'pTk_vt'    => trim((string) ($data['tk_vt'] ?? '')),
            'pTk_dt'    => trim((string) ($data['tk_dt'] ?? '')),
            'pTk_dtnb'  => trim((string) ($data['tk_dtnb'] ?? '')),
            'pTk_gv'    => trim((string) ($data['tk_gv'] ?? '')),
            'pTk_tl'    => trim((string) ($data['tk_tl'] ?? '')),
            'pTk_ck'    => trim((string) ($data['tk_ck'] ?? '')),
            'pKsd'      => !empty($data['ksd']) ? 1 : 0,
            'pLUser'    => $user,
        ]);

        $row = $result->first();
        $ret = is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_nhvt' => $maNhvt, 'ret' => (int) $ret];
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
