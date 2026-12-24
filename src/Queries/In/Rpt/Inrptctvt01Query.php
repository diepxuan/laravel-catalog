<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptCTVT01;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO **CHI TIẾT VẬT TƯ 01** `INRptCTVT01` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `In\Rpt\Inrptctvt01` (+ 2 alias) và API
 * `Api\V1\In\Rpt\Inrptctvt01Controller` (+ 2 alias) đều gọi `asINRptCTVT01`.
 *
 * ## ⚠️ `ma_vt` + `ma_kho` BẮT BUỘC (dấu `=` — không LIKE)
 *
 * SP definition: `WHERE ... a.ma_vt = @pMa_vt AND a.ma_kho = @pMa_kho ...`
 * → **để trống một trong hai = 0 dòng**.
 *
 * ## 10 tham số SP
 *
 * | Query | SP param |
 * |---|---|
 * | `ngay1` | `pNgay1` |
 * | `ngay2` | `pNgay2` |
 * | `ma_vt` | `pMa_vt` (**bắt buộc**) |
 * | `ma_kho` | `pMa_kho` (**bắt buộc**) |
 * | `ma_vitri` | `pMa_vitri` |
 * | `mau_bc` | `pMau_bc` (`'01'` sổ chi tiết vật tư, `'02'` thẻ kho) |
 * | `dvt` | `pDVT` |
 * | `tk_vt` | `pTK_vt` |
 * | `ma_nt` | `pMa_nt` (mặc định `VND`) |
 * | `ma_cty` | `pMa_cty` |
 *
 * ## Dữ liệu thật
 *
 * Bảng `InCt` (1.778.486 dòng). Browser thật **360 dòng** (CUNHN16 + KKCN,
 * kỳ 2026).
 *
 * Nguồn dữ liệu: `asINRptCTVT01`.
 */
final class Inrptctvt01Query
{
    use ResolvesCompany;

    /**
     * Danh sách dòng báo cáo.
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

        return AsINRptCTVT01::call([
            'pMa_cty'  => $companyCode,
            'pNgay1'   => isset($q['ngay1']) && '' !== trim((string) $q['ngay1']) ? trim((string) $q['ngay1']) : now()->startOfMonth()->toDateString(),
            'pNgay2'   => isset($q['ngay2']) && '' !== trim((string) $q['ngay2']) ? trim((string) $q['ngay2']) : now()->toDateString(),
            'pMa_vt'   => trim((string) ($q['ma_vt'] ?? '')),
            'pMa_kho'  => trim((string) ($q['ma_kho'] ?? '')),
            'pMa_vitri' => trim((string) ($q['ma_vitri'] ?? '')),
            'pMau_bc'  => trim((string) ($q['mau_bc'] ?? '02')),
            'pDVT'     => trim((string) ($q['dvt'] ?? '')),
            'pTK_vt'   => trim((string) ($q['tk_vt'] ?? '')),
            'pMa_nt'   => trim((string) ($q['ma_nt'] ?? 'VND')),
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
