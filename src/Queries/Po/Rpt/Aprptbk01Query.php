<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Po\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsAPRptBK01;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO **BẢNG KÊ HÓA ĐƠN PHẢI TRẢ** `APRptBK01` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Po\Rpt\Aprptbk01` (extends `AbstractReport`) và API
 * `Api\V1\Po\Rpt\Aprptbk01Controller` đều gọi `asAPRptBK01`.
 *
 * ## ⚠️ 17 tham số filter PHẢI LÀ CHUỖI RỖNG `''` (không null)
 *
 * SP dùng SQL động: `case when @pX = ''` — NULL rơi nhánh else → **luôn 0 dòng**.
 * Web đã đổi 17 tham số mặc định `?string = null` → `string = ''` (task 019).
 * Query này gửi `''` khi không truyền.
 *
 * ## 19 tham số SP
 *
 * | Query | SP param |
 * |---|---|
 * | `ngay1` | `pNgay1` |
 * | `ngay2` | `pNgay2` |
 * | `ma_kh` | `pMa_kh` |
 * | `ma_vt` | `pMa_vt` |
 * | `ma_nhvt` | `pMa_nhvt` |
 * | `ma_kho` | `pMa_kho` |
 * | `ma_lo` | `pMa_lo` |
 * | `ma_phi` | `pMa_phi` |
 * | `ma_spct` | `pMa_spct` |
 * | `ma_bp` | `pMa_bp` |
 * | `ma_nt` | `pMa_nt` |
 * | `ma_hd` | `pMa_hd` |
 * | `so_pn` | `pSo_PN` |
 * | `soct1` | `pSoct1` |
 * | `soct2` | `pSoct2` |
 * | `ma_plkh1` | `pMa_plkh1` |
 * | `ma_plkh2` | `pMa_plkh2` |
 * | `ma_plkh3` | `pMa_plkh3` |
 * | `ma_cty` | `pMa_cty` |
 *
 * ## Dữ liệu thật
 *
 * Kỳ 2026-12: **17 dòng**; kỳ 2026 cả năm: **1.519 dòng**.
 *
 * Nguồn dữ liệu: `asAPRptBK01`.
 */
final class Aprptbk01Query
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

        $v = static fn (string $key): string => trim((string) ($q[$key] ?? ''));

        return AsAPRptBK01::call([
            'pMa_cty'   => $companyCode,
            'pNgay1'    => $v('ngay1') !== '' ? $v('ngay1') : now()->startOfMonth()->toDateString(),
            'pNgay2'    => $v('ngay2') !== '' ? $v('ngay2') : now()->toDateString(),
            'pMa_kh'    => $v('ma_kh'),
            'pMa_vt'    => $v('ma_vt'),
            'pMa_nhvt'  => $v('ma_nhvt'),
            'pMa_kho'   => $v('ma_kho'),
            'pMa_lo'    => $v('ma_lo'),
            'pMa_phi'   => $v('ma_phi'),
            'pMa_spct'  => $v('ma_spct'),
            'pMa_bp'    => $v('ma_bp'),
            'pMa_nt'    => $v('ma_nt'),
            'pMa_hd'    => $v('ma_hd'),
            'pSo_PN'    => $v('so_pn'),
            'pSoct1'    => $v('soct1'),
            'pSoct2'    => $v('soct2'),
            'pMa_plkh1' => $v('ma_plkh1'),
            'pMa_plkh2' => $v('ma_plkh2'),
            'pMa_plkh3' => $v('ma_plkh3'),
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
