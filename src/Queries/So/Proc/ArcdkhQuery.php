<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Proc;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsARGetCDKH;
use Illuminate\Support\Collection;

/**
 * Đọc **SỐ DƯ ĐẦU KỲ CÔNG NỢ KH** `ARCDKH` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `So\Proc\Arcdkh` (+ alias `Po\Proc\Arcdkh`) và API
 * `Api\V1\So\Proc\ArcdkhController` (+ alias) đều gọi `asARGetCDKH`.
 *
 * ## 8 tham số SP `asARGetCDKH`
 *
 * | Query | SP param |
 * |---|---|
 * | `nam` | `pNam` (mặc định năm hiện tại) |
 * | `tk` | `pTk` |
 * | `ma_kh` | `pMa_kh` |
 * | `ma_cty` | `pMa_Cty` |
 * | `ma_hd` | `pMa_hd` |
 * | `ma_bp` | `pMa_bp` |
 * | `ma_spct` | `pMa_spct` |
 * | `loai` | `pLoai` |
 *
 * Web gọi `asARGetCDKH pMa_Cty, pNam, pTk, pMa_kh, pMa_hd='', pMa_bp='',
 * pMa_spct='', pLoai=''` → **351 dòng** (cty 001, năm 2026).
 *
 * ## Chỉ đọc — web chỉ có bảng + ô tìm kiếm (lọc client).
 *
 * Nguồn dữ liệu: `asARGetCDKH`.
 */
final class ArcdkhQuery
{
    use ResolvesCompany;

    /**
     * Danh sách công nợ KH.
     *
     * @param array<string, mixed> $q     Bộ lọc từ request
     * @param null|string          $maCty
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsARGetCDKH::call([
            'pMa_Cty'  => $companyCode,
            'pNam'     => isset($q['nam']) && is_numeric($q['nam']) ? (int) $q['nam'] : (int) now()->year,
            'pTk'      => trim((string) ($q['tk'] ?? '')),
            'pMa_kh'   => trim((string) ($q['ma_kh'] ?? '')),
            'pMa_hd'   => trim((string) ($q['ma_hd'] ?? '')),
            'pMa_bp'   => trim((string) ($q['ma_bp'] ?? '')),
            'pMa_spct' => trim((string) ($q['ma_spct'] ?? '')),
            'pLoai'    => trim((string) ($q['loai'] ?? '')),
        ]);
    }

    /**
     * Tên cột của dòng đầu.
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
}
