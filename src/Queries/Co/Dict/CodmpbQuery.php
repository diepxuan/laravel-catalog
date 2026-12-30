<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Co\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsCODelDMPB;
use Diepxuan\Simba\StoredProcedures\AsCOGetDMPB;
use Diepxuan\Simba\StoredProcedures\AsCOInsDMPB;
use Diepxuan\Simba\StoredProcedures\AsCOUpdDMPB;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục BÚT TOÁN PHÂN BỔ TỰ ĐỘNG `CoDmPb` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Co\Dict\Codmpb` và API
 * `Api\V1\Co\Dict\CodmpbController` đều gọi class này.
 *
 * ## ⚠️ PHÂN BIỆT: Codmpb (bút toán) ≠ CoPb (phân bổ chi phí)
 *
 * | | |
 * |---|---|
 * | `Co\Dict\Codmpb` — task 462 | menu `18.90.20` — bút toán phân bổ tự động |
 * | `Co\Vch\Copb` — task 468 | menu `18.10.05` — phân bổ chi phí tự động |
 *
 * Đây là **danh mục bút toán** (`CoDmPb`), khác với màn phân bổ chi phí
 * (`Copb`).
 *
 * ## Vì sao chỉ đọc
 *
 * View `co/dict/codmpb.blade.php` chỉ có 2 ô lọc (`pModuleId`, `search`),
 * không nút thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## Dữ liệu thật
 *
 * | cty | Số dòng | module |
 * |---|---:|---|
 * | 001 | **0** | CO |
 * | 002 | **2** | CO |
 *
 * Bảng `CoDmPb` — khoá chính phức hợp `ma_cty` + `id` + `tk_pb` + `moduleid`.
 * API dùng `id` làm định danh (đủ duy nhất trong phạm vi module/công ty).
 *
 * Nguồn dữ liệu: `asCOGetDMPB` (pMa_cty, pModuleId).
 */
final class CodmpbQuery
{
    use ResolvesCompany;

    /** Module mặc định — đồng bộ web `Co\Dict\Codmpb::$pModuleId = 'CO'`. */
    public const DEFAULT_MODULE = 'CO';

    /**
     * Danh sách bút toán phân bổ.
     *
     * @param null|string $moduleId module (mặc định `CO`)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $moduleId = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $module = strtoupper(trim((string) ($moduleId ?? '')));
        if ('' === $module) {
            $module = self::DEFAULT_MODULE;
        }

        return AsCOGetDMPB::call([
            'pMa_cty'   => $companyCode,
            'pModuleId' => $module,
        ]);
    }

    /**
     * Một bút toán theo `id` — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findById(string $id, ?string $moduleId = null, ?string $maCty = null): ?object
    {
        $target = trim($id);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($moduleId, $maCty) as $row) {
            if (trim((string) $this->value($row, 'id')) === $target) {
                return $row;
            }
        }

        return null;
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }

    /**
     * Tạo bút toán phân bổ (asCOInsDMPB) — task 581.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,id:int,ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsCOInsDMPB::class, $data, $maCty, $user);
    }

    /**
     * Cập nhật bút toán phân bổ (asCOUpdDMPB) — task 581.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,id:int,ret:int}
     */
    public function update(string $id, array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsCOUpdDMPB::class, $data + ['id' => (int) $id], $maCty, $user);
    }

    /**
     * Xoá bút toán phân bổ (asCODelDMPB) — task 581.
     */
    public function delete(string $id, string $tkPb = '', ?string $moduleId = null, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $module = strtoupper(trim((string) ($moduleId ?? '')));
        if ('' === $module) {
            $module = self::DEFAULT_MODULE;
        }

        $res = AsCODelDMPB::call([
            'pMa_cty' => $companyCode,
            'pId'     => (int) $id,
            'pTk_pb'  => $tkPb,
            'pMa_ct'  => $module,
        ]);

        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);
        if (0 !== (int) $ret) {
            throw new \InvalidArgumentException("Không thể xoá bút toán id '{$id}' (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,id:int,ret:int}
     */
    private function persist(string $spClass, array $data, ?string $maCty, string $user): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $module = strtoupper(trim((string) ($data['module_id'] ?? '')));
        if ('' === $module) {
            $module = self::DEFAULT_MODULE;
        }

        $payload = [
            'pMa_cty'   => $companyCode,
            'pStt'      => (int) ($data['stt'] ?? 0),
            'pTen_bt'   => trim((string) ($data['ten_bt'] ?? '')),
            'pTk_pb'    => trim((string) ($data['tk_pb'] ?? '')),
            'pSo_ct'    => trim((string) ($data['so_ct'] ?? '')),
            'pKsd'      => (bool) ($data['ksd'] ?? true),
            'pUser'     => $user,
            'pTheoSPCT' => (bool) ($data['theospct'] ?? false),
            'pTheoBP'   => (bool) ($data['theobp'] ?? false),
            'pTheoTKDU' => (bool) ($data['theotkdu'] ?? false),
            'pModuleId' => $module,
        ];
        if (isset($data['id'])) {
            $payload['pID'] = (int) $data['id'];
        }

        $res = $spClass::call($payload);
        $first = $res->first();
        $ret = is_array($first) ? ($first['pRet'] ?? 0) : ($first->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'id' => (int) ($data['id'] ?? 0), 'ret' => (int) $ret];
    }
}
