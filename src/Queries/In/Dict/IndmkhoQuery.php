<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Queries\In\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINDelDMKHO;
use Diepxuan\Simba\StoredProcedures\AsINGetDMKHO;
use Diepxuan\Simba\StoredProcedures\AsINInsDMKHO;
use Diepxuan\Simba\StoredProcedures\AsINUpdDMKHO;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục kho hàng (`InDmKho`).
 *
 * TẦNG DÙNG CHUNG — web và API cùng gọi class này, nên nghiệp vụ "lấy danh
 * sách kho" chỉ tồn tại ở MỘT chỗ.
 *
 * Đối xứng với web:
 *   Web:  Diepxuan\Catalog\Http\Livewire\In\Dict\Indmkho          (route in.dict.indmkho)
 *   API:  Diepxuan\Catalog\Http\Api\V1\In\Dict\IndmkhoController  (route api.v1.in.dict.indmkho)
 *   Cả hai cùng gọi: Diepxuan\Catalog\Queries\In\Dict\IndmkhoQuery
 *
 * Nguồn dữ liệu: SP `asINGetDMKHO` (simba-docs/asia/SP_INDEX.md).
 * Không query Eloquent trực tiếp — AGENTS.md §2.
 */
final class IndmkhoQuery
{
    use ResolvesCompany;

    /**
     * Danh sách kho của MỘT công ty.
     *
     * KHÔNG có fallback hằng số. Trước đây hàm này fallback `SModel::CTY`
     * ('001') nên web/API luôn đọc công ty 001 dù user thuộc công ty khác, và
     * che giấu trường hợp chưa xác định được công ty.
     *
     * `$maCty` null thì lấy từ `CatalogService` (session); nếu cả hai đều rỗng
     * thì Query ném exception thay vì đoán.
     *
     * @param null|string $maCty Mã công ty NVARCHAR(3), vd '001' (null = session)
     * @param null|string $maKho Lọc theo mã kho (null = tất cả)
     *
     * @return Collection<int, object>
     */
    public function list(?string $maCty = null, ?string $maKho = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);

        // Không cho client truyền `ma_cty` tuỳ ý để đọc dữ liệu công ty khác.
        $this->assertCompanyAccess($companyCode);

        return AsINGetDMKHO::call([
            'pMa_Cty' => $companyCode,
            'pMa_kho' => $maKho,
            'pStruct' => null,
        ]);
    }

    /**
     * Lấy đúng 1 kho theo mã — khớp CHÍNH XÁC, không prefix.
     *
     * SP `asINGetDMKHO` nhận `pMa_kho` là prefix search, nên phải lọc lại để
     * tránh trả nhầm (bài học ARDMKH: `ARDMKH` vs `ARDMKH2`).
     *
     * @return null|object
     */
    public function findByCode(string $maKho, ?string $maCty = null): ?object
    {
        $target = strtoupper(trim($maKho));

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maCty, $maKho) as $row) {
            $code = strtoupper(trim((string) $this->value($row, 'ma_kho')));

            if ($code === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * SP trả tên cột có thể khác hoa/thường tuỳ driver — đọc được cả 2 kiểu.
     */
    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? $row->{ucfirst($key)} ?? null;
    }

    /**
     * Tạo kho (asINInsDMKHO) — task 579.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_kho:string,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $maKho = strtoupper(trim((string) ($data['ma_kho'] ?? '')));
        if ('' === $maKho) {
            throw new \InvalidArgumentException('Thiếu `ma_kho` khi tạo kho.');
        }

        return $this->persist(AsINInsDMKHO::class, $maKho, $data, $maCty, $user);
    }

    /**
     * Cập nhật kho (asINUpdDMKHO) — task 579.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_kho:string,ret:int}
     */
    public function update(string $maKho, array $data, ?string $maCty = null, string $user = ''): array
    {
        $maKho = strtoupper(trim($maKho));
        if ('' === $maKho) {
            throw new \InvalidArgumentException('Thiếu `ma_kho` khi cập nhật kho.');
        }

        return $this->persist(AsINUpdDMKHO::class, $maKho, $data, $maCty, $user);
    }

    /**
     * Xoá kho (asINDelDMKHO) — task 579.
     */
    public function delete(string $maKho, ?string $maCty = null): bool
    {
        $maKho = strtoupper(trim($maKho));
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsINDelDMKHO::call([
            'pMa_cty' => $companyCode,
            'pMa_kho' => $maKho,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá kho '{$maKho}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_kho:string,ret:int}
     */
    private function persist(string $spClass, string $maKho, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = $spClass::call([
            'pMa_cty'    => $companyCode,
            'pMa_kho'    => $maKho,
            'pTen_kho'   => trim((string) ($data['ten_kho'] ?? '')),
            'pKho_dl'    => (bool) ($data['kho_dl'] ?? false),
            'pTk_dl'     => trim((string) ($data['tk_dl'] ?? '')),
            'pStt_ntxt'  => (int) ($data['stt_ntxt'] ?? 0),
            'pDia_chi'   => trim((string) ($data['dia_chi'] ?? '')),
            'pNguoi_lh'  => trim((string) ($data['nguoi_lh'] ?? '')),
            'pTel'       => trim((string) ($data['tel'] ?? '')),
            'pFax'       => trim((string) ($data['fax'] ?? '')),
            'pEmail'     => trim((string) ($data['email'] ?? '')),
            'pKsd'       => (bool) ($data['ksd'] ?? true),
            'pLUser'     => $user,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_kho' => $maKho, 'ret' => (int) $ret];
    }
}
